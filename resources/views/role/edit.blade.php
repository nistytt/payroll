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
                
                    <form method="POST" action="{{ route('role.update') }}" class="_dForm">
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Role Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="hidden" class="form-control" name="id" value="{{$role->id}}">
                                <input type="text" class="form-control" name="role_name" value="{{$role->name}}">
                            </div>    
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Assign Permissions</label>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            
                            
                            <div class="col-md-8 _dForm-col-right">
                                <button type="button" class="btn btn-warning" onclick="checkUncheck(true)">Check All</button>
                                /
                                <button type="button" class="btn btn-warning" onclick="checkUncheck(false)">Uncheck all</button>
                            </div>
                            <br><br>
                            @foreach ($permission as $key => $data)
                                <div class="col-md-8 _dForm-col-right">
                                    <p style="font-size:20px;font-weight:bolder">{{ $key }}</p>
                                </div>

                                @foreach ($data as $item)
                                {{-- @dd(in_array($item->name,$role->permissions),$item->name,$role->permissions); --}}
                                    <div class="col-md-8 _dForm-col-right">
                                        <input type="checkbox" name="permissions[]" value="{{ $item->name }}" {{ in_array($item->name,$role->permissions) ? 'checked' : '' }}>
                                        {{-- <label for="vehicle1"> {{ $item->name. " ( Notes: - " .$item->notes ." )" }}</label> --}}
                                        <label for="vehicle1"> {{ $item->name }}</label>
                                    </div>
                                @endforeach

                                <div class="col-md-8 _dForm-col-right">
                                    <br>
                                </div>
                            @endforeach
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
<script>
    function checkUncheck(param){
        if(param){
            $('input:checkbox').prop('checked', true);
        }else{
            $('input:checkbox').prop('checked', false);
        }
    }
</script>
@endsection
