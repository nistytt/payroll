@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Designation</h2>
    </div> --}}
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                @if(isset($designation_dtl))
                    <form method="POST" action="{{ route('designation.update', ['designation' => $designation_dtl->desig_id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('designation.store') }}" class="_dForm" enctype="multipart/form-data">
                @endif
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Designation Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control @error('desig_name') is-invalid @enderror" name="desig_name" @isset($designation_dtl) value="{{ $designation_dtl->desig_name }}" @endisset>
                                @error('desig_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Type</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="desig_type" @isset($designation_dtl) value="{{ $designation_dtl->desig_type }}" @endisset>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Designation icon</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="file" class="form-control" name="desig_icon" {{-- @isset($designation_dtl) value="{{ $designation_dtl->desig_icon }}" @endisset --}}>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Designation icon</label> --}}
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button type="submit" class="btn _btn _btn-small">
                                    @if(isset($office_dtl))
                                            Update
                                    @else
                                        {{ __('Submit') }}
                                    @endif
                                </button>
                            </div>
                        </div>
                        {{-- <div class="text-left">
                            <button type="submit" class="btn _btn _btn-small">
                                @if(isset($office_dtl))
                                        Update
                                @else
                                    {{ __('Submit') }}
                                @endif
                            </button>
                        </div> --}}
                    </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
