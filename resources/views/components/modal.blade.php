{{--
    Modal Bootstrap. Dibuka lewat tombol:  data-bs-toggle="modal" data-bs-target="#idModal"
    (tombol "Ubah" juga membawa data-action & data-values, diisi otomatis oleh public/assets/js/app.js).
    Pakai:
        <x-modal id="modalTambah" :lebar="true" :buka-saat-error="true">
            <x-slot:judul>Tambah Data</x-slot:judul>
            ...isi modal: <form> dengan .modal-body dan .modal-footer...
        </x-modal>
--}}
@props(['id', 'judul' => '', 'lebar' => false, 'bukaSaatError' => false])
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true" @if ($bukaSaatError) data-open-on-error @endif>
    <div class="modal-dialog modal-dialog-centered {{ $lebar ? 'modal-lg' : '' }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $judul }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            {{ $slot }}
        </div>
    </div>
</div>
