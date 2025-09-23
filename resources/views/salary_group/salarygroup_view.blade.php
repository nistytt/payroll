@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Salary Group Details</h2>
    </div> --}}
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">

                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Bank Name</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $salary_group_dtl->bank_master->bank_name ?? '' }}
                    </div>
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Salary Group Name</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $salary_group_dtl->group_name }}
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Salary Description</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $salary_group_dtl->description }}
                    </div>
                </div>
                 <!-- Form Group  -->
                 <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        {{-- <label class="_dLabel">Salary Group icon</label> --}}
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        <a href="{{ route('salary_group.index') }}" class="btn _btn _btn-small"> Back</a>
                    </div>
                </div>
                {{-- <div class="text-left">

                    <a href="{{ route('designation.index') }}" class="btn _btn _btn-small"> Back</a>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
