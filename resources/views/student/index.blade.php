@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-4 pt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2>Students Data</h2>
                    <a href="{{ route('student.create') }}" class="btn btn-primary">Add Student</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Roll</th>
                                <th>Depertment</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $item)
                            <tr> 
                                <th>{{ $loop -> iteration }}</th>
                                <td>{{ $item -> st_name }}</td>
                                <td>{{ $item -> roll }}</td>
                                <td>{{ $item -> depertment }}</td>
                                <td>{{ $item -> address }}</td>
                                <td>{{ $item -> phone }}</td>
                                <td class="d-flex">
                                    <a href="{{ route('student.show', $item -> id) }}" class="btn btn-link">Show</a>
                                    <a href="{{ route('student.edit', $item -> id) }}" class="btn btn-link">Edit</a>
                                    <form action="{{ route('student.destroy', $item -> id) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection