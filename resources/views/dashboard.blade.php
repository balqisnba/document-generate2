<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>

<p>Welcome</p>

<hr>

<h3>Modules</h3>

<div style="display:flex; gap:20px;">

    <a href="/generate" style="padding:20px; border:1px solid black;"> 
        ⚙️ Generation
    </a>

    <a href="/documents" style="padding:20px; border:1px solid black;">
        📄 Documents
    </a>

    <a href="/students" style="padding:20px; border:1px solid black;">
        🎓 Students
    </a>
</div>

<hr>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>

</body>
</html>