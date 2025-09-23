@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                @if(isset($component_dtl))
                    <form method="POST" action="{{ route('component.update', ['component' => $component_dtl->comp_id]) }}">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('component.store') }}" class="_dForm">
                @endif
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Component Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="comp_name" @isset($component_dtl) value="{{ $component_dtl->comp_name }}" @endisset>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Contribution Type</label>
                            </div>
                            
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="comp_type" value="{{ isset($component_dtl) ?  $component_dtl->comp_type : 'other' }}" readonly>
                            </div>

                        </div>


                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button type="submit" class="btn _btn _btn-small">
                                    @if(isset($component_dtl))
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
