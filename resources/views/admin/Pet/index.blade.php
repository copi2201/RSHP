<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Hewan</th>
            <th>Pemilik</th>
            <th>Jenis Hewan</th>
            <th>Ras Hewan</th>
            <th>Jenis Kelamin</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pet as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->nama_hewan }}</td>
                <td>{{ $p->pemilik->nama_pemilik ?? '-' }}</td>
                <td>{{ $p->jenisHewan->nama_jenis_hewan ?? '-' }}</td>
                <td>{{ $p->rasHewan->nama_ras ?? '-' }}</td>
                <td>{{ $p->jenis_kelamin }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
