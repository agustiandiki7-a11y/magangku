{{--
    Kolom unggah foto dengan pratinjau. Pakai di dalam <form enctype="multipart/form-data">:
        <x-foto-field label="Foto lowongan" :foto="$lowongan->foto_url" />
    - Pilih file  -> pratinjau muncul sebelum disimpan (public/assets/js/app.js)
    - Centang "Hapus foto" -> foto lama dihapus saat disimpan
    Di dalam modal "Ubah", foto lama diisi otomatis dari data-values (kunci foto_url).
--}}
@props(['label' => 'Foto', 'foto' => null, 'nama' => 'foto'])
<div class="photo-field mb-3" @if ($foto) data-foto="{{ $foto }}" @endif>
    <label class="form-label">{{ $label }} <span class="text-body-secondary fw-normal">(JPG, PNG, WEBP, maks. 2 MB)</span></label>
    <img class="upload-preview" alt="Pratinjau foto">
    <input type="file" name="{{ $nama }}" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
    <div class="form-check mt-2 hapus-foto hidden">
        <input type="checkbox" name="hapus_foto" value="1" class="form-check-input" id="hapus_{{ $nama }}_{{ md5($label) }}">
        <label class="form-check-label small" for="hapus_{{ $nama }}_{{ md5($label) }}">Hapus foto yang ada</label>
    </div>
</div>
