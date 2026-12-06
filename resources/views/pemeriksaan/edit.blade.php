<x-app>

    <x-slot:title>{{ $title }}</x-slot>


    <form method="POST" action="{{ route('pemeriksaan.update', $pemeriksaan->id) }}">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="dokter_id" class="form-label">Dokter</label>
            <select class="form-select @error('dokter_id') is-invalid @enderror" id="dokter_id" name="dokter_id">
                <option value="">-- Pilih Dokter --</option>
                @foreach ($dokters as $dokter)
                    <option value="{{ $dokter->id }}"
                        {{ old('dokter_id', $pemeriksaan->dokter_id) == $dokter->id ? 'selected' : '' }}>
                        {{ $dokter->nama ?? $dokter->nama_dokter }}
                        @if (!empty($dokter->spesialisasi))
                            ({{ $dokter->spesialisasi }})
                        @endif
                    </option>
                @endforeach
                </option>
            </select>

            @error('dokter_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="pasien_id" class="form-label">Pasien</label>
            <select class="form-select @error('pasien_id') is-invalid @enderror" id="pasien_id" name="pasien_id">
                <option value="">-- Pilih Pasien --</option>
                @foreach ($pasiens as $pasien)
                    <option value="{{ $pasien->id }}"
                        {{ old('pasien_id', $pemeriksaan->pasien_id) == $pasien->id ? 'selected' : '' }}>
                        {{ $pasien->nama ?? $pasien->nama_pasien }}
                    </option>
                @endforeach
            </select>

            @error('pasien_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_pemeriksaan" class="form-label">Tanggal Pemeriksaan</label>
            <input type="date" class="form-control @error('tanggal_pemeriksaan') is-invalid @enderror"
                id="tanggal_pemeriksaan" name="tanggal_pemeriksaan"
                value="{{ old('tanggal_pemeriksaan', $pemeriksaan->tanggal_pemeriksaan) }}">

            @error('tanggal_pemeriksaan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="keluhan" class="form-label">Keluhan</label>
            <input type="text" class="form-control @error('keluhan') is-invalid @enderror" id="keluhan"
                name="keluhan" value="{{ old('keluhan', $pemeriksaan->keluhan) }}">

            @error('keluhan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="diagnosis" class="form-label">Diagnosis</label>
            <input type="text" class="form-control @error('diagnosis') is-invalid @enderror" id="diagnosis"
                name="diagnosis" value="{{ old('diagnosis', $pemeriksaan->diagnosis) }}">

            @error('diagnosis')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tindakan" class="form-label">Tindakan</label>
            <input type="text" class="form-control @error('tindakan') is-invalid @enderror" id="tindakan"
                name="tindakan" value="{{ old('tindakan', $pemeriksaan->tindakan) }}">

            @error('tindakan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="biaya" class="form-label">Biaya</label>
            <input type="number" class="form-control @error('biaya') is-invalid @enderror" id="biaya"
                name="biaya" value="{{ old('biaya', $pemeriksaan->biaya) }}">

            @error('biaya')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan</label>
            <input type="text" class="form-control @error('catatan') is-invalid @enderror" id="catatan"
                name="catatan" value="{{ old('catatan', $pemeriksaan->catatan) }}">

            @error('catatan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a class="btn btn-warning" href="{{ route('pemeriksaan.index') }}" role="button">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-app>
