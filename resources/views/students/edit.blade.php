<h2>Edit Student</h2>

<form method="POST" action="/students/update/{{ $student->id }}">

@csrf

Name
<input type="text" name="name" value="{{ $student->name }}">

Email
<input type="email" name="email" value="{{ $student->email }}">

Phone
<input type="text" name="phone" value="{{ $student->phone }}">

<button type="submit">Update</button>

</form>