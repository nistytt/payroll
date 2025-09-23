@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                @include('errors.message')
                @if(isset($bank_dtl))
                    <form method="POST" action="{{ route('bank.update', ['bank' => $bank_dtl->bank_id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('bank.store') }}" class="_dForm" enctype="multipart/form-data">
                @endif
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" name="bank_name" value="{{ isset($bank_dtl) ? $bank_dtl->bank_name : old('bank_name') ?? '' }}" required>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Account Number</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="number" class="form-control @error('bank_account_number') is-invalid @enderror" name="bank_account_number" value="{{ isset($bank_dtl) ? $bank_dtl->bank_account_number : old('bank_account_number') ?? '' }}" required>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank IFSC Code</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control @error('bank_ifsc_code') is-invalid @enderror" name="bank_ifsc_code" value="{{ isset($bank_dtl) ? $bank_dtl->bank_ifsc_code : old('bank_ifsc_code') ?? '' }}" required>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Upload Code</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control @error('bank_uploaded_code') is-invalid @enderror" name="bank_uploaded_code" value="{{ isset($bank_dtl) ? $bank_dtl->bank_uploaded_code : old('bank_uploaded_code') ?? '' }}" required>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Address</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control @error('bank_address') is-invalid @enderror" name="bank_address" value="{{ isset($bank_dtl) ? $bank_dtl->bank_address : old('bank_address') ?? '' }}" >
                            </div>
                        </div>


                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Designation icon</label> --}}
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button type="submit" class="btn _btn _btn-small">
                                    @if(isset($bank_dtl))
                                            Update
                                    @else
                                        {{ __('Submit') }}
                                    @endif
                                </button>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
