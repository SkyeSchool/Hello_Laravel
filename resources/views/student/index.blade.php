<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Students</title>
</head>

<body>
    <h1>Student List</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>NAMA</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswa as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>
                        <form method="POST" action="{{ route('student.delete', $s->id) }}">
                            <a class="btn btn-primary" data-toggle="tooltip" title='Edit'
                                href="{{ route('student.edit', $s->id) }}">Edit</i></a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger " data-toggle="tooltip"
                                title='Delete'>Delete</i></button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
