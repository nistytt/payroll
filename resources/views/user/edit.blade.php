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
                
                    <form method="POST" action="{{ route('user.update') }}" class="_dForm">
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="hidden" class="form-control" name="id" value="{{$user->id}}">
                            <input type="text" class="form-control"name="name" value="{{$user->name}}" required>
                            </div>    
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Email</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="email" class="form-control" name="email" value="{{$user->email}}" required>
                            </div>    
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Change Password</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="password" value="" >
                            </div>    
                        </div>

                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Assign Role</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select id="cars" name="role" class="form-control">
                                    @foreach ($roles as $item)
                                        <option value="{{ $item->id }}" {{ $user->role_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>  
                       

                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button type="submit" class="btn _btn _btn-small">
                                    
                                        {{ __('Submit') }}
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
