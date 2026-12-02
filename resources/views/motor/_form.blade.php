<div class="mb-3">
    <label for="pelanggan_id" class="form-label">Pemilik</label>
    <select id="pelanggan_id" name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror">
        <option value="">-- Pilih pelanggan --</option>
        @foreach ($daftarPelanggan as $p)
            <option value="{{ $p->id }}" @selected(old('pelanggan_id', $motor->pelanggan_id ?? '') == $p->id)>{{ $p->nama }}</option>
        @endforeach
    </select>
    @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="no_polisi" class="form-label">No. Polisi</label>
    <input type="text" id="no_polisi" name="no_polisi" value="{{ old('no_polisi', $motor->no_polisi ?? '') }}"
           class="form-control @error('no_polisi') is-invalid @enderror" placeholder="B 1234 ABC">
    @error('no_polisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="merek" class="form-label">Merek</label>
    <input type="text" id="merek" name="merek" value="{{ old('merek', $motor->merek ?? '') }}"
           class="form-control @error('merek') is-invalid @enderror" placeholder="Honda">
    @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tipe" class="form-label">Tipe</label>
    <input type="text" id="tipe" name="tipe" value="{{ old('tipe', $motor->tipe ?? '') }}"
           class="form-control @error('tipe') is-invalid @enderror" placeholder="Beat">
    @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tahun" class="form-label">Tahun</label>
    <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $motor->tahun ?? '') }}"
           class="form-control @error('tahun') is-invalid @enderror" placeholder="2020">
    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>