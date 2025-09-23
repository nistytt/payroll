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
                @if(isset($payfixation_dtl))
                    <form method="POST" action="{{ route('payfixation.update', ['payfixation' => $payfixation_dtl->id]) }}">
                        @method('PUT')
                @else
                    <form method="POST" action="{{ route('payfixation.store') }}" class="_dForm">
                @endif
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Component Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
								<select name="comp_type" id="comp_type" class="form-control" required>
                                    <option value="">Select Contribution Type</option>
                                    @forelse($component_lists as $component_list)
                                    	<option value="{{ $component_list->comp_id }}|{{ $component_list->comp_type }}"@isset($payfixation_dtl){{ $payfixation_dtl->sal_comp_id == $component_list->comp_id ? 'selected':'' }}@endisset>{{ $component_list->comp_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Employee Unique ID</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
								<select name="emp_id" id="emp_id" class="form-control js-example-basic-single" required>
                                    <option value="">Select Employee Unique ID</option>
                                    @forelse($employee_lists as $employee_list)
                                    	<option value="{{ $employee_list->emp_id }}" @isset($payfixation_dtl){{ $payfixation_dtl->emp_id == $employee_list->emp_id ? 'selected':'' }}@endisset>{{ $employee_list->employee_uniq_id }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                        	<div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Value</label>
                            </div>

                            <div class="col-md-8 _dForm-col-right">
                               <input type="Number" name="value" class="form-control" min="0" onkeydown="javascript: return event.keyCode == 69 ? false : true" value="{{ isset($payfixation_dtl)? $payfixation_dtl->value: ''}}" required>
                            </div>

                        </div>


                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Contact Number</label> --}}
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
                        {{-- <div class="text-left">

                        </div> --}}
                    </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $('.js-example-basic-single').select2();
        });
    </script>
@endpush
