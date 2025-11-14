<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pemilik</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pemilik as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->nama_pemilik }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->no_telp }}</td>
                <td>{{ $p->email }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
