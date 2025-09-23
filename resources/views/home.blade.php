@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
            <div class="card-header">Dashboard <span class="float-right"><a href="{{url('')}}"></a>&nbsp;&nbsp;<a href="{{ url('sample_payroll') }}"><i class="fa fa-download" aria-hidden="true"></i></a></span></div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form action="{{ url('upload_payroll') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="upload_file">
                        <button type="submit"><i class="fa fa-upload" aria-hidden="true"></i></button>
                    </form>
                    You are logged in!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
