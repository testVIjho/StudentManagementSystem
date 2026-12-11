@extends('layout.default')

@section('main')

<div class="container mt-4">
    @if(session('success'))
   <p style="color:green;">
    {{ session('success')}}
   </p>
   @endif
<div class="d-flex justify-content-between align-items-center mb-3">
<h2>User List</h2>
<!-- <a href="{{route('student.create')}}" class="btn btn-primary">Add User</a> -->
</div>
<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
    <tr>
        <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date Of Birth</th>
                 <th>Actions</th>

    </tr>
</thead>
<tbody>
    @foreach($users as $user)
    <tr>
    <td>{{$user->id}}</td>
    <td>{{$user->name}}</td>
    <td>{{$user->email}}</td>
    <td>{{$user->profile->phone ?? ''}}</td>
    <td>{{$user->profile->date_of_birth ?? ''}}</td>
    <td>
        <a href="{{route('user.edit',$user->id)}}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{route('user.destroy',$user->id)}}" method="POST" class="d-inline" >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure Do you want to delete this Student')">Delete</button>
        </form>
    </td>
   
</tr>

    @endforeach
</tbody>
</table>
</div>
@endsection


