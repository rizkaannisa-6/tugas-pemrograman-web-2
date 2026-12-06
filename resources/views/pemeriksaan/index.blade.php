<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (@session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('pemeriksaan.create') }}" role="button">Create Pemeriksaan</a>

    <table id="example"
        class="table table-striped table-hover table-bordered align-middle text-middle text-center mt-3">
        <thead class="table-primary align-middle text-center">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nama Dokter</th>
                <th scope="col">Nama Pasien</th>
                <th scope="col">Tanggal Pemeriksaan</th>
                <th scope="col">Keluhan</th>
                <th scope="col">Diagnosis</th>
                <th scope="col">Tindakan</th>
                <th scope="col">Biaya</th>
                <th scope="col">Catatan</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($pemeriksaans as $pemeriksaan)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $pemeriksaan->dokter->nama_dokter ?? $pemeriksaan->dokter_id }}</td>
                    <td>{{ $pemeriksaan->pasien->nama_pasien ?? $pemeriksaan->pasien_id }}</td>
                    <td>{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d-m-Y') }}</td>
                    <td>{{ $pemeriksaan->keluhan }}</td>
                    <td>{{ $pemeriksaan->diagnosis }}</td>
                    <td>{{ $pemeriksaan->tindakan }}</td>
                    <td>Rp {{ number_format($pemeriksaan->biaya, 0, ',', '.') }}</td>
                    <td>{{ $pemeriksaan->catatan }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a class="btn btn-info" href="{{ route('pemeriksaan.show', $pemeriksaan) }}"
                            role="button">Detail</a>

                        <a class="btn btn-warning" href="{{ route('pemeriksaan.edit', $pemeriksaan) }}"
                            role="button">Edit</a>

                        <form method="POST" action="{{ route('pemeriksaan.destroy', $pemeriksaan) }}"
                            class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>

</x-app>
