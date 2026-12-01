@extends('layout.default')

@section('main')

<div class="container mt-4">
    
<div class="d-flex justify-content-between align-items-center mb-3">
<h2>Student Report</h2>
</div>
<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
    <tr>
        <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Marks</th>

    </tr>
</thead>
<tbody>
    @foreach($students as $student)
    <tr>
    <td>{{$student->id}}</td>
    <td>{{$student->student}}</td>
    <td>{{$student->email}}</td>
    <td>{{$student->course}}</td>
    <td>{{$student->marks}}</td>
</tr>

    @endforeach
</tbody>
</table>
{{$students->links()}}
</div>
@endsection

