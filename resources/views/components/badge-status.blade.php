@props(['status'])
@php
    // status => [teks, warna badge]
    $peta = [
        'diajukan' => ['Diajukan', 'info'],
        'diproses' => ['Diproses', 'warn'],
        'diterima' => ['Diterima', 'ok'],
        'ditolak' => ['Ditolak', 'bad'],
        'menunggu' => ['Menunggu', 'warn'],
        'disetujui' => ['Disetujui', 'ok'],
        'revisi' => ['Revisi', 'bad'],
        'aktif' => ['Aktif', 'ok'],
        'selesai' => ['Selesai', 'muted'],
        'buka' => ['Dibuka', 'ok'],
        'tutup' => ['Ditutup', 'muted'],
        'tampil' => ['Tampil', 'ok'],
        'sembunyi' => ['Disembunyikan', 'muted'],
    ];
    [$teks, $warna] = $peta[$status] ?? [ucfirst($status), 'muted'];
@endphp
@php
    // warna logis -> kelas Bootstrap 5.3 (varian "subtle": lembut tetapi mudah dibedakan)
    $kelas = [
        'ok' => 'bg-success-subtle text-success-emphasis',
        'warn' => 'bg-warning-subtle text-warning-emphasis',
        'bad' => 'bg-danger-subtle text-danger-emphasis',
        'info' => 'bg-primary-subtle text-primary-emphasis',
        'muted' => 'bg-secondary-subtle text-secondary-emphasis',
    ][$warna];
@endphp
<span class="badge rounded-pill badge-status {{ $kelas }}">{{ $teks }}</span>
