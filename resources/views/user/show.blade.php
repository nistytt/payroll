@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                 <!-- show errors or success  -->
                 @include('errors.message')
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role name</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($users as $item)
                        @php
                            $edit = route('user.edit',['id'=>$item->id]);
                            $destroy = route('user.destroy',['id'=>$item->id]);
                        @endphp
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->role->name ?? '' }}</td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" onclick="window.location.href='{{ $edit }}'">Edit</button> &nbsp;&nbsp;
                                    <button type="button" class="btn btn-danger btn-sm" onclick="if(!confirm('Are you sure!')){return false;}window.location.href='{{ $destroy }}'">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                        
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->
                        
</div>
@endsection
