<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @if (@session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('dokter.create') }}" role="button">Create Dokter</a>

    <table id="example"
        class="table table-striped table-hover table-bordered align-middle text-middle text-center mt-3">
        <thead class="table-primary align-middle text-center">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nomor SIP</th>
                <th scope="col">Nama Dokter</th>
                <th scope="col">Spesialisasi</th>
                <th scope="col">Nomor HP</th>
                <th scope="col">Alamat</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($dokters as $dokter)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $dokter->nomor_sip }}</td>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td>{{ $dokter->no_hp }}</td>
                    <td>{{ $dokter->alamat }}</td>
                    <td>{{ $dokter->status }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a class="btn btn-info" href="{{ route('dokter.show', $dokter) }}" role="button">Detail</a>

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
