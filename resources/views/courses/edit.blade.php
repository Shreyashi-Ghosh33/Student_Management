@extends('layouts.app')

@section('content')

<div class="container">

<h2>Edit Course</h2>

<form action="{{ route('courses.update',$course->id) }}" method="POST">

@csrf

<div class="mb-3">
<label>Course Name</label>
<input type="text" name="course_name" class="form-control"
value="{{ $course->course_name }}">
</div>

<div class="mb-3">
<label>Course Code</label>
<input type="text" name="course_code" class="form-control"
value="{{ $course->course_code }}">
</div>

<div class="mb-3">
<label>Duration</label>
<input type="text" name="duration" class="form-control"
value="{{ $course->duration }}">
</div>

<button class="btn btn-success">Update</button>

<a href="{{ route('courses.index') }}" class="btn btn-secondary">
Back
</a>

</form>

</div>

@endsection