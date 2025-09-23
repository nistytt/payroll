@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                @include('errors.message')
                <form method="POST" action="{{ route('doChangePass') }}" >
                    @csrf
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">New Password</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="password"  required>
                        </div>
                    </div>

                    {{-- <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Confirm New Password</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="password" class="form-control" name="c_password"  required>
                        </div>
                    </div> --}}
                    <div class="col-md-8 _dForm-col-right">
                        <button type="submit" class="btn _btn _btn-small">
                                {{ __('Submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
