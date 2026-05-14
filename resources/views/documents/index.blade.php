<!DOCTYPE html>
<html>
<head>
    <title>Document Page</title>
</head>
<body>

<h2>Documents</h2>

<a href="/dashboard">Back</a><br><br>


<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Name</th>
            <th>Student ID</th>
            <th>Batch ID</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
    </thead>

    <tbody>
        @foreach($documents as $doc)
        <tr>
            <td>{{ $doc->name }}</td>
            <td>{{ $doc->student_id }}</td>
            <td>{{ $doc->batch_id }}</td>
            <td>{{ $doc->status }}</td>
            <td>{{ $doc->created_at }}</td>
            <td>{{ $doc->updated_at }}</td>
            <td>
                <a href="/documents/{{ $doc->id }}">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>