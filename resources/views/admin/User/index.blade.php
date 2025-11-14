<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $index => $u)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role->nama_role ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
