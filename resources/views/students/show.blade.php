<h2>Student Detail</h2>

{{-- <p><b>Name:</b> {{ $student->name }}</p>
<p><b>Matric No:</b> {{ $student->matric_no }}</p>
<p><b>Programme:</b> {{ $student->programme }}</p>
<p><b>Faculty:</b> {{ $student->faculty }}</p>
<p><b>Graduation Year:</b> {{ $student->graduation_year }}</p>
<p><b>Type:</b> {{ $student->studentType->name }}</p> --}}

<br>

<a href="/students">Back</a>

<br>
@if($exists)
    <iframe 
        src="{{ $streamUrl }}" 
        width="100%" 
        height="800px" 
        style="border: none;">
    </iframe>
@endif       
