<x-app>

    <x-slot:title>{{ $title }}</x-slot>


    <form method="POST" action="{{ route('dokter.store') }}">
        @csrf


        <div class="mb-3">
            <label for="nama_dokter" class="form-label">Nama Dokter</label>
            <input type="text" class="form-control @error('nama_dokter') is-invalid @enderror" id="nama_dokter"
                name="nama_dokter" value="{{ old('nama_dokter') }}">

            @error('nama_dokter')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nomor_sip" class="form-label">Nomor SIP</label>
            <input type="text" class="form-control @error('nomor_sip') is-invalid @enderror" id="nomor_sip"
                name="nomor_sip" value="{{ old('nomor_sip') }}">

            @error('nomor_sip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="spesialisasi" class="form-label">Spesialisasi</label>
            <select class="form-select @error('spesialisasi') is-invalid @enderror" id="spesialisasi"
                name="spesialisasi">
                <option value="">-- Pilih Spesialisasi --</option>
                <option value="umum" {{ old('spesialisasi') == 'umum' ? 'selected' : '' }}>Umum
                </option>
                <option value="anak" {{ old('spesialisasi') == 'anak' ? 'selected' : '' }}>Anak
                </option>
                <option value="gigi" {{ old('spesialisasi') == 'gigi' ? 'selected' : '' }}>Gigi
                </option>
                <option value="penyakit_dalam" {{ old('spesialisasi') == 'penyakit_dalam' ? 'selected' : '' }}>Penyakit
                    Dalam
                </option>
            </select>

            @error('spesialisasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp"
                name="no_hp" value="{{ old('no_hp') }}">

            @error('no_hp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat">{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                <option value="">-- Pilih Status --</option>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif
                </option>
                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif
                </option>
            </select>

            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>



        <a class="btn btn-warning" href="{{ route('dokter.index') }}" role="button">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-app>
