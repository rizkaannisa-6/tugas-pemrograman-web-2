<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (@session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary" href="{{ route('dokter.create') }}" role="button">Create Dokter</a>

    <table class="table table-striped table-hover table-bordered align-middle text-middle text-center mt-3">
        <thead class="table-primary align-middle text-center">
            <tr>
                <th scope="col">#</th>
                <th scope="col">No Rekam Medis</th>
                <th scope="col">Nama Dokter</th>
                <th scope="col">Jenis Kelamin</th>
                <th scope="col">Tanggal Lahir</th>
                <th scope="col">Alamat</th>
                <th scope="col">No Telepon</th>
                <th scope="col">Golongan Darah</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($dokters as $dokter)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $dokter->no_rekam_medis }}</td>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->jenis_kelamin }}</td>
                    <td>{{ \Carbon\Carbon::parse($dokter->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $dokter->alamat }}</td>
                    <td>{{ $dokter->no_telepon }}</td>
                    <td>{{ $dokter->golongan_darah }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a class="btn btn-warning" href="{{ route('dokter.edit', $dokter) }}" role="button">Edit</a>

                        <form method="POST" action="{{ route('dokter.destroy', $dokter) }}" class="d-inline">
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
