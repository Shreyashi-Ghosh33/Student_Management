@extends('layouts.app')

@section('content')

<h2>Course List</h2>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">Add Course</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Code</th>
<th>Duration</th>
<th>Action</th>
</tr>

@foreach($courses as $course)

<tr>
<td>{{ $course->id }}</td>
<td>{{ $course->course_name }}</td>
<td>{{ $course->course_code }}</td>
<td>{{ $course->duration }}</td>

<td>

<a href="{{ route('courses.edit',$course->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('courses.destroy',$course->id) }}" method="POST" style="display:inline;">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection