@extends('layouts.app')

@section('content')
<div class="col-lg-12" style="display:flex;justify-content:center">
    <div class="col-lg-4 jumbotron">
  
           
                <h3 class="text-center mb-4">Update Student</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('student.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $student->id }}">

                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Student Name" value="{{ old('name', $student->name) }}">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="text" name="roll_no" class="form-control" placeholder="Student Roll No" value="{{ old('roll_no', $student->roll_no) }}">
                        @error('roll_no')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="text" name="class" class="form-control" placeholder="Student Class" value="{{ old('class', $student->class) }}">
                        @error('class')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="text" name="fee" class="form-control" placeholder="Student Fee" value="{{ old('fee', $student->fee) }}">
                        @error('fee')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
