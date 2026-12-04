@extends('layout.default')

@section('main')

<div class="container mt-4">
    
<div class="d-flex justify-content-between align-items-center mb-3">
<h2>Student Filter</h2>
</div>
<form action ="{{ route('student.filter') }}" method="GET">
     <div class="container-fluid p-4" style="background: #b8bcbc;">
        <div class="row justify-content-center">
            <div class="col-md-9">
                 <div class="input-group shadow-sm">
                     <input type="text" name="name" class="form-control" placeholder="Search name" value="{{ request('name') }}">
                     <input type="number" name="age" class="form-control" placeholder="Enter age" value="{{ request('age') }}">
                     <button type="submit" class="btn" style="background: #febd69;">
                        <i class="bi bi-search"></i>search
                    </button>
                </div>
                <div style="height: 10px; background: #263342;"></div>
            </div>
        </div>
     </div>
   
</form>
<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
    <tr>
        <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Age</th>

    </tr>
</thead>
<tbody>
    @foreach($students as $student)
    <tr>
    <td>{{$student->id}}</td>
    <td>{{$student->name}}</td>
    <td>{{$student->email}}</td>
    <td>{{$student->course_name}}</td>
    <td>{{$student->age}}</td>
</tr>

    @endforeach
</tbody>
</table>
<div class="d-flex justify-content-center">
        {{ $students->links() }}
    </div>
</div>
@endsection

