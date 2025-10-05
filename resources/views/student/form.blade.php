@extends('layouts.app')

@section('content')
<div class="col-lg-12" style="display:flex;justify-content:center">
    <div class="col-lg-4 jumbotron">
        <h3 class="text-center">Student Form</h3>
        <hr>

        {{-- Show All Errors at the Top (Optional) --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/save-student-data" method="POST">
            @csrf

            {{-- Name Field --}}
            <input type="text" class="form-control" name="name" placeholder="Student Name" value="{{ old('name') }}">
            @if ($errors->has('name'))
                <span class="text-danger">{{ $errors->first('name') }}</span>
            @endif
            <br>

            {{-- Roll No Field --}}
            <input type="text" class="form-control" name="roll_no" placeholder="Student Roll No" value="{{ old('roll_no') }}">
            @if ($errors->has('roll_no'))
                <span class="text-danger">{{ $errors->first('roll_no') }}</span>
            @endif
            <br>

            {{-- Class Field --}}
            <input type="text" class="form-control" name="class" placeholder="Student Class" value="{{ old('class') }}">
            @if ($errors->has('class'))
                <span class="text-danger">{{ $errors->first('class') }}</span>
            @endif
            <br>

            {{-- Fee Field --}}
            <input type="text" class="form-control" name="fee" placeholder="Student Fee" value="{{ old('fee') }}">
            @if ($errors->has('fee'))
                <span class="text-danger">{{ $errors->first('fee') }}</span>
            @endif
            <br>

            <button class="btn btn-success btn-block">Save</button>
        </form>
    </div>
</div>
@endsection

    
