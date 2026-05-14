<!DOCTYPE html>
<html>
<head>
    <title>Generate Document</title>
</head>
<body>

<h2>Generate Document</h2>

<a href="/dashboard">Back</a>
<br><br>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(isset($document))
    <p>
        <strong>Status:</strong>
        <span id="statusText">{{ $document->status }}</span>
    </p>

    <p id="successMsg" style="color: green; display:none;">
        ✅ File generation completed successfully.
    </p>
@endif

<form method="POST" 
        action="{{ route('generate.submit') }}"
        onsubmit="return confirmGenerate();">
    @csrf

    <label>Document Type:</label>
    <select name="document_type" required>
        @foreach($documentTypes as $type)
            <option value="{{ $type }}">{{ $type }}</option>
        @endforeach
    </select>

    <button type="submit">Generate</button>
</form>

<script>
const documentId = "{{ $document?->id ?? '' }}";

if (documentId) {
    const interval = setInterval(() => {
        fetch(`/documents/${documentId}/status`)
            .then(res => res.json())
            .then(data => {
                const status = data.status;

                // update visible status text
                const statusEl = document.getElementById('statusText');
                if (statusEl) {
                    statusEl.innerText = status;
                }

                // show success message
                if (status === 'DOWNLOAD') {
                    clearInterval(interval);
                    document.getElementById('successMsg').style.display = 'block';
                }
            })
            .catch(err => console.error(err));
    }, 2000); // check every 2 seconds
}
</script>


</body>
</html>