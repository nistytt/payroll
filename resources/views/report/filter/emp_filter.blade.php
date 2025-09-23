<div class="col-sm-12">
    <form action="" method="GET">
        <div class="row">
            <div class="form-group col-md-3">
                <label>Employee Payroll Id</label>
                <input type="text" placeholder="Employee Payroll Id" id="employee_uniq_id" name="employee_uniq_id" value="{{ Request::get('employee_uniq_id') ?? '' }}">
            </div>
            <div class="form-group col-md-3">
                <label>Salary Group</label>
                <select name="salary_group" id="salary_group" class="form-control">
                    <option value="">Select Salary Group</option>
                    @foreach(\App\SalaryGroup::all() as $salary_group)
                        <option value="{{ $salary_group->salary_id }}" {{ Request::get('salary_group')== $salary_group->salary_id ? 'selected' : '' }}>{{ $salary_group->group_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Office</label>
                <select name="office_id" id="office_id" class="form-control js-example-basic-single">
                    <option value="">Select Office</option>
                    @foreach (\App\Office::all() as $office)
                        <option value="{{ $office->emp_office_id }}" {{ Request::get('office_id')== $office->emp_office_id ? 'selected' : '' }}>{{ $office->emp_office_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Designation</label>
                <select class="form-control" name="desig_id" id="desig_id">
                    <option value="">Select Designation</option>
                    @foreach (\App\DesignationMaster::all() as $design)
                        <option value="{{ $design->desig_id }}" {{ Request::get('office_id')== $design->desig_id ? 'selected' : '' }}>{{ $design->desig_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-12">
                <div class="table-responsive" style="width: 100%;">
                    <table class="table table-bordered"  style="font-size: 12px !important;">
                        <thead>
                            @foreach ($emp_cols as $key => $item)
                                @if (($key) % 5 === 0)  
                                    <tr role="row">
                                @endif

                                    <th style="padding: 2px"> 
                                        <input  type="checkbox" 
                                                name="filters[{{ $item->emp_master_name }}]" 
                                                value="{{ $item->name }}" 
                                                {{ Request::has('filters') && in_array($item->emp_master_name, array_keys(Request::get('filters'))) ? 'checked':'' }} > 
                                        {{ $item->name }} 
                                    </th>

                                @if (($key+1) % 5 === 0)
                                    </tr>
                                @endif
                            @endforeach
                            
                        </thead>

                    </table>
                </div>
            </div>
            <div class="form-group col-md-3" style="margin-top: auto;">
                <label>&nbsp;&nbsp;</label>
                <button type="submit" class="btn _btn" id="search_btn">Generate</button>
            </div>
            <div class="form-group col-md-3" style="margin-top: auto;">
                <label>&nbsp;&nbsp;</label>
                <a href="{{ route(Route::currentRouteName()) }}" class="btn _btn" >Reset Filter</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function(){
            $('.js-example-basic-single').select2();
        });
    </script>
@endpush