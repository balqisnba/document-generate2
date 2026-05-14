<!DOCTYPE html>
<html>
<head>
    <title>Document Detail</title>
</head>
<body>

<h2>Document Detail</h2>

<p><b>ID:</b> {{ $documents->id }}</p>

<p><b>Student ID:</b> {{ $documents->student_id }}</p>

<p><b>Name:</b> {{ $documents->name }}</p>

<p><b>Batch ID:</b> {{ $documents->batch_id }}</p>

<p><b>Status:</b> {{ $documents->status }}</p>

<p><b>Created At:</b> {{ $documents->created_at }}</p>

<p><b>Updated At:</b> {{ $documents->updated_at }}</p>

<hr>

<a href="/documents">Back</a>

</body>
</html>