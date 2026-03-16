@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form method="POST" action="{{ route('students.store') }}">

@csrf

<div class="mb-3">

<label>Name</label>

<input type="text" name="name" class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control">

</div>

<div class="mb-3">

<label>Phone</label>

<input type="text" name="phone" class="form-control">

</div>

<div class="mb-3">

<label>Course</label>

<select name="course_id" class="form-control">

@foreach($courses as $course)

<option value="{{ $course->id }}">
{{ $course->course_name }}
</option>

@endforeach

</select>

</div>

<button class="btn btn-success">Save</button>

</form>

@endsection