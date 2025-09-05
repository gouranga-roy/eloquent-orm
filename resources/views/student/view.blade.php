@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-4 pt-4">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2>Student Details</h2>
                    <a href="{{ route('student.index') }}" class="btn btn-primary">Home</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td>{{ $studentGet -> st_name }}</td>
                            </tr>
                            <tr>
                                <th>Roll</th>
                                <td>{{ $studentGet -> roll }}</td>
                            </tr>
                            <tr>
                                <th>Depertment</th>
                                <td>{{ $studentGet -> depertment }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $studentGet -> address }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $studentGet -> phone }}</td>
                            </tr>
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection