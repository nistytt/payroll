@extends('layouts.app_sujanix')

@push('styles')
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @if ($message = Session::get('success'))
                <div class="col-sm-12 alert alert-success alert-block">
                <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>{{ $message }}</strong>
                </div>
            @endif
        </div>
        <div class="row">
            <div class="col-sm-12" style="text-align: center">
                <h3>Welcome to 'Sujanix' Payroll ERP</h3>
            </div>
            <hr>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection

@push('scripts')
@endpush