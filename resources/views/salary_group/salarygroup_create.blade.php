@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                @if(isset($salary_group_dtl))
                    <form method="POST" action="{{ route('salary_group.update', ['salary_group' => $salary_group_dtl->salary_id]) }}" enctype="multipart/form-data">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('salary_group.store') }}" class="_dForm" enctype="multipart/form-data">
                @endif
                        @csrf
                        <!-- Form Group  -->
                         <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Project Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="proj_name" id="proj_name" class="form-control" required>
                                    <option value="">Select Project</option>
                                    @foreach (\App\Project::all() as $item)
                                        <option value="{{ $item->proj_name }}" {{ isset($salary_group_dtl) && $item->proj_name == $salary_group_dtl->proj_name ? 'selected':'' }}>{{ $item->proj_name }}</option>
                                    @endforeach
                                </select>
                            </div>    
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="bank_id" id="bank_id" class="form-control" required>
                                    <option value="">Select Bank</option>
                                    @foreach (\App\BankMaster::all() as $item)
                                        <option value="{{ $item->bank_id }}" {{ isset($salary_group_dtl) && $item->bank_id == $salary_group_dtl->bank_id ? 'selected':'' }}>{{ $item->bank_name."-".$item->bank_account_number }}</option>
                                    @endforeach
                                </select>
                            </div>    
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Salary Group Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control @error('group_name') is-invalid @enderror" name="group_name" @isset($salary_group_dtl) value="{{ $salary_group_dtl->group_name }}" @endisset>
                                @error('group_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Salary Description</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control @error('description') is-invalid @enderror" name="description" @isset($salary_group_dtl) value="{{ $salary_group_dtl->description }}" @endisset>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Salary Group icon</label> --}}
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
