<h1>Students</h1>

<br><a href="/dashboard">Back</a><br><br>

<table border="1">
    <tr>
        <th>Matric No</th>
        <th>Name</th>
        <th>Programme Code</th>
        <th>Faculty Code</th>
        <th>Year</th>
    </tr>

    @foreach($students as $student)
        <tr>
            <td>{{ $student->matric_no }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->programme_code }}</td>
            <td>{{ $student->faculty_code }}</td>
            <td>{{ $student->graduation_year }}</td>
        </tr>
    @endforeach
</table>

