@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h4>Total Students</h4>
<h2>{{ $totalStudents }}</h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white">
<div class="card-body">
<h4>Total Courses</h4>
<h2>{{ $totalCourses }}</h2>
</div>
</div>
</div>

</div>

<br>

<h4>Latest Students</h4>

<table class="table table-bordered">

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
</tr>

@foreach($latestStudents as $student)

<tr>
<td>{{ $student->name }}</td>
<td>{{ $student->email }}</td>
<td>{{ $student->phone }}</td>
</tr>

@endforeach

</table>

@endsection