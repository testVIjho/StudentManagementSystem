@extends('layout.default')


@section('main')
<div class="container mt-5">
     <div class="row justify-content-center">
        <div class="col-12 col-md-4">
    <div class="card shadow">
        <div class="card-body">

            <h2 class="text-primary">User Form</h2>

            <form action="{{ route('user.update',$user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name',$user->name) }}"
                    >

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="text"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email',$user->email) }}"
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        value="{{ old('password') }}"
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>

                    <input
                        type="tel"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone',$user->profile?->phone) }}"
                    >

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Date Of Birth</label>

                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control @error('date_of_birth') is-invalid @enderror"
                        value="{{ old('date_of_birth',$user->profile?->date_of_birth) }}"
                    >

                    @error('date_of_birth')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    Submit
                </button>
            </form>

        </div>
    </div>
        </div>
     </div>
</div>

@endsection

@section('footer')
<h3>Create Student</h3>
@endsection