<!-- @extends('layout.course') -->


@section('main')
<div class="container mt-5">
     <div class="row justify-content-center">
        <div class="col-12 col-md-4">
    <div class="card shadow">
        <div class="card-body">

            <h2 class="text-primary">Course Form</h2>

            <form action="{{ route('course.update',$course->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name',$course->name) }}"
                    >

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <input
                        type="text"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        value="{{ old('description',$course->description) }}"
                    >

                    @error('description')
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