<div class="mb-3">
    <label for="servis_id" class="form-label">Servis</label>
    <select id="servis_id" name="servis_id" class="form-select @error('servis_id') is-invalid @enderror">
        <option value="">-- Pilih servis --</option>
        @foreach ($daftarServis as $s)
            <option value="{{ $s->id }}" @selected(old('servis_id', $pembayaran->servis_id ?? '') == $s->id)>
                #{{ $s->id }} - {{ $s->motor->no_polisi }} (Biaya Rp {{ number_format($s->biaya, 0, ',', '.') }})
            </option>
        @endforeach
    </select>
    @error('servis_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tanggal_bayar" class="form-label">Tanggal Bayar</label>
    <input type="date" id="tanggal_bayar" name="tanggal_bayar"
           value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar ?? date('Y-m-d')) }}"
           class="form-control @error('tanggal_bayar') is-invalid @enderror">
    @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="jumlah_bayar" class="form-label">Jumlah Bayar</label>
    <div class="input-group has-validation">
        <span class="input-group-text">Rp</span>
        <input type="number" min="0" id="jumlah_bayar" name="jumlah_bayar"
               value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar ?? '') }}"
               class="form-control @error('jumlah_bayar') is-invalid @enderror">
        @error('jumlah_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-text">Status Lunas / Belum lunas ditentukan otomatis dari biaya servis.</div>
</div>

<div class="mb-3">
    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
    <select id="metode_pembayaran" name="metode_pembayaran" class="form-select @error('metode_pembayaran') is-invalid @enderror">
        @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('metode_pembayaran', $pembayaran->metode_pembayaran ?? 'tunai') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('metode_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>