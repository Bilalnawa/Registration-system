@extends('layouts.app')

@section('content')
<div class="container" style="display:flex; justify-content:center;">
    <div class="col-lg-10">
        <h3 class="text-center">Student List</h3>
        <hr>
        <a href="{{ route('student.form') }}" class="btn btn-primary mb-3">Add+</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Roll No</th>
                    <th>Class</th>
                    <th>Fee</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($list as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->roll_no }}</td>
                        <td>{{ $item->class }}</td>
                        <td>{{ $item->fee }}</td>
                        <td>
                            <a href="{{ route('student.edit', $item->id) }}" class="btn btn-sm btn-warning">Update</a>
                        </td>
                        <td>
                            <a href="{{ route('student.delete', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection