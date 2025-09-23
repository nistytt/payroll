@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Employee Office</h2>                   
    </div> --}}
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
               
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Employee Office Name</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $office_dtl->emp_office_name }}
                    </div>
                    
                </div>
                <!-- Form Group  -->
                {{-- <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Project Name</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $office_dtl->emp_proj_name }}
                    </div>    
                </div> --}}
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Office Address</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $office_dtl->emp_office_add }}
                    </div>    
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Contact Number</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $office_dtl->emp_office_number }}
                    </div>    
                </div>
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        {{-- <label class="_dLabel">Contact Number</label> --}}
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        <a href="{{ route('office.index') }}" class="btn _btn _btn-small"> Back</a>
                    </div>    
                </div>
                {{-- <div class="text-left">
                    
                    <a href="{{ route('office.index') }}" class="btn _btn _btn-small"> Back</a>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Div : Begin -->
                        
</div>
@endsection
