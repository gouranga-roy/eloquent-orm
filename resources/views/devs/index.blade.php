@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-4 pt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2>Developer Data</h2>
                    <a href="{{ route('devs.create') }}" class="btn btn-primary">Add Student</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Birth Year</th>
                                <th>Total Marks</th>
                                <th>Created</th>
                                <th>Actiion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($devs as $item)
                            <tr> 
                                <td>{{ $loop -> iteration }}</td>
                                <td>{{ $item -> full_name }}</td>
                                <td>{{ $item -> birth_year }}</td>
                                <td>{{ $item -> total_marks }}</td>
                                <td>{{ $item -> getTimeAgoAttribute() }}</td>
                                <td class="d-flex">
                                    <a href="#" class="btn btn-link">Show</a>
                                    <a href="#" class="btn btn-link">Edit</a>
                                    <form action="#" method="post">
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