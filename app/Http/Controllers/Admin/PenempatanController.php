<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\Penempatan;
use App\Support\Sistem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin memantau dan mengelola penempatan magang.
 * Penempatan dibuat otomatis saat lamaran diterima (lihat Admin\LamaranController);
 * di sini admin bisa mengganti mentor, mengubah tanggal, dan menandai selesai.
 */
class PenempatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penempatan::with(['mahasiswa.user', 'mentor.user', 'lamaran.lowongan.perusahaan'])->withCount('logbook')->latest();

        if (in_array($request->query('status'), ['aktif', 'selesai'], true)) {
            $query->where('status', $request->query('status'));
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->whereHas('mahasiswa.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
        }

        return view('pages.admin.penempatan.index', [
            'daftar' => $query->paginate(10)->withQueryString(),
            'hitung' => Penempatan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'mentor' => Mentor::with(['user', 'perusahaan'])->get(),
        ]);
    }

    public function update(Request $request, Penempatan $penempatan): RedirectResponse
    {
        $data = $request->validate([
            'mentor_id' => ['required', 'exists:mentor,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'status' => ['required', Rule::in(['aktif', 'selesai'])],
        ], [
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $penempatan->load(['mahasiswa.user', 'lamaran.lowongan']);
        $mentor = Mentor::with('user')->findOrFail($data['mentor_id']);

        // Mentor harus dari perusahaan yang sama dengan lowongan yang dilamar.
        if ($mentor->perusahaan_id !== $penempatan->lamaran->lowongan->perusahaan_id) {
            return back()->with('gagal', 'Mentor harus berasal dari perusahaan yang sama dengan lowongan.');
        }
        // Satu mahasiswa hanya boleh punya satu penempatan aktif.
        if ($data['status'] === 'aktif' && Penempatan::where('mahasiswa_id', $penempatan->mahasiswa_id)
            ->where('status', 'aktif')->where('id', '!=', $penempatan->id)->exists()) {
            return back()->with('gagal', 'Mahasiswa ini sudah punya penempatan aktif lain.');
        }

        $mentorBerubah = $penempatan->mentor_id !== (int) $data['mentor_id'];
        $penempatan->update($data);

        $namaMhs = $penempatan->mahasiswa->user->name;
        if ($mentorBerubah) {
            Sistem::notifikasi($mentor->user_id, 'Mahasiswa bimbingan baru', "{$namaMhs} ditempatkan di bawah bimbingan Anda.", '/mentor/mahasiswa');
            Sistem::notifikasi($penempatan->mahasiswa->user_id, 'Mentor pembimbing diperbarui', "Mentor Anda sekarang {$mentor->user->name}.", '/mahasiswa');
        }
        Sistem::catat('penempatan.ubah', "Mengubah penempatan {$namaMhs}");

        return back()->with('sukses', 'Penempatan diperbarui.');
    }
}
