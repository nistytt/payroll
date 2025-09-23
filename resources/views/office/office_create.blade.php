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
                @include('errors.message')

                @if(isset($office_dtl))
                    <form method="POST" action="{{ route('office.update', ['office' => $office_dtl->emp_office_id]) }}">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('office.store') }}" class="_dForm">
                @endif
                        @csrf
                        <!-- Form Group  -->
                        <input type="hidden" class="form-control" name="proj_name"  value=null>

                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Project Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="proj_name" id="proj_name" class="form-control" required>
                                    <option value="">Select Project</option>
                                    @foreach (\App\Project::all() as $item)
                                        <option value="{{ $item->proj_name }}" {{ isset($office_dtl) && $item->proj_name == $office_dtl->emp_proj_name ? 'selected':'' }}>{{ $item->proj_name }}</option>
                                    @endforeach
                                </select>
                            </div>    
                        </div> --}}
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Employee Office Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control @error('office_name') is-invalid @enderror" name="office_name" @isset($office_dtl) value="{{ $office_dtl->emp_office_name }}" @endisset>
                                @error('office_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror 
                            </div>
                            
                        </div>
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Salary group</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="salary_group" id="salary_group" class="form-control" required>
                                    <option value="">Select Salary group</option>
                                    @foreach (\App\SalaryGroup::all() as $item)
                                        <option value="{{ $item->group_name }}">{{ $item->group_name }}</option>
                                    @endforeach
                                </select>

                            </div>    
                        </div> --}}
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Office Address</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <textarea class="form-control" name="office_add" rows="4">@isset($office_dtl){{ $office_dtl->emp_office_add }}@endisset</textarea>
                            </div>    
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Contact Number</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="contact_num" @isset($office_dtl) value="{{ $office_dtl->emp_office_number }}" @endisset>
                            </div>    
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Contact Number</label> --}}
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
                            
                        </div> --}}
                    </form>
            </div>
            
        </div>
    </div>
    <!-- Div : Begin -->
                        
</div>
@endsection
