@extends('layout.course')
@section('main')
<div class="container mt-4">
    <h2>Course</h2>
    <table class="table table-borderd table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
            <td>{{$course->id}}</td>
            <td>{{$course->name}}</td>
            <td>{{$course->description}}</td>
            <td>
                <a href="{{route('course.edit', $course->id)}}" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="{{route('course.destroy',$course->id)}}" class="d-inline">
                @csrf    
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are You Sure Do you want to Delete the course')">Delete</button>
                </form>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection