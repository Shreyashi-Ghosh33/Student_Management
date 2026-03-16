<!DOCTYPE html>
<html>
<head>
<title>Contact Form</title>
</head>
<body>

<h2>Contact Form</h2>


<form method="POST" action="{{route('student.store')}}">
@csrf

<label>Name</label><br>
<input type="text" name="name">
<span style="color:red">@error('name') {{ $message }} @enderror</span>
<br><br>

<label>Email</label><br>
<input type="text" name="email">
<span style="color:red">@error('email') {{ $message }} @enderror</span>
<br><br>

<label>Contact</label><br>
<input type="text" name="contact">
<span style="color:red">@error('contact') {{ $message }} @enderror</span>
<br><br>

<button type="submit">Submit</button>

</form>

</body>
</html>