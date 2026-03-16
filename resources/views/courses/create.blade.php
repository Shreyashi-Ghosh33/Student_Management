@extends('layouts.app')

@section('content')

<h2>Add Course</h2>

<form method="POST" action="{{ route('courses.store') }}">

@csrf

<div class="mb-3">

<label>Course Name</label>

<input type="text" name="course_name" class="form-control">

</div>

<div class="mb-3">

<label>Course Code</label>

<input type="text" name="course_code" class="form-control">

</div>

<div class="mb-3">

<label>Duration</label>

<input type="text" name="duration" class="form-control">

</div>

<button class="btn btn-success">Save</button>

</form>

@endsection