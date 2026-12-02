<div class="mb-3">
    <label for="motor_id" class="form-label">Motor</label>
    <select id="motor_id" name="motor_id" class="form-select @error('motor_id') is-invalid @enderror">
        <option value="">-- Pilih motor --</option>
        @foreach ($daftarMotor as $m)
            <option value="{{ $m->id }}" @selected(old('motor_id', $servis->motor_id ?? '') == $m->id)>
                {{ $m->no_polisi }} - {{ $m->merek }} {{ $m->tipe }} ({{ $m->pelanggan->nama }})
            </option>
        @endforeach
    </select>
    @error('motor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tanggal_servis" class="form-label">Tanggal Servis</label>
    <input type="date" id="tanggal_servis" name="tanggal_servis"
           value="{{ old('tanggal_servis', $servis->tanggal_servis ?? date('Y-m-d')) }}"
           class="form-control @error('tanggal_servis') is-invalid @enderror">
    @error('tanggal_servis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="keluhan" class="form-label">Keluhan</label>
    <textarea id="keluhan" name="keluhan" rows="3"
              class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $servis->keluhan ?? '') }}</textarea>
    @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tindakan" class="form-label">Tindakan (opsional)</label>
    <textarea id="tindakan" name="tindakan" rows="3"
              class="form-control @error('tindakan') is-invalid @enderror">{{ old('tindakan', $servis->tindakan ?? '') }}</textarea>
    @error('tindakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (['menunggu', 'dikerjakan', 'selesai'] as $st)
            <option value="{{ $st }}" @selected(old('status', $servis->status ?? 'menunggu') === $st)>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="biaya" class="form-label">Biaya</label>
    <div class="input-group has-validation">
        <span class="input-group-text">Rp</span>
        <input type="number" min="0" id="biaya" name="biaya" value="{{ old('biaya', $servis->biaya ?? 0) }}"
               class="form-control @error('biaya') is-invalid @enderror">
        @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>