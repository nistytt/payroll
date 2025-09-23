@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Bank Details</h2>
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
                        {{ $bank_dtl->bank_name }}
                    </div>

                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Bank Account Number</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $bank_dtl->bank_account_number }}
                    </div>
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Bank IFSC Code</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $bank_dtl->bank_ifsc_code }}
                    </div>
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Bank Upload Code</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $bank_dtl->bank_uploaded_code }}
                    </div>
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Bank Address</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $bank_dtl->bank_address }}
                    </div>
                </div>
                 <!-- Form Group  -->
                 <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        <a href="{{ route('bank.index') }}" class="btn _btn _btn-small"> Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
