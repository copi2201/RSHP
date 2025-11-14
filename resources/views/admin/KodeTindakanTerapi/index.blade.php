<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Tindakan</th>
            <th>Nama Tindakan</th>
            <th>Tarif</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kodeTindakanTerapi as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $t->kode_tindakan }}</td>
                <td>{{ $t->nama_tindakan }}</td>
                <td>{{ number_format($t->tarif, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
