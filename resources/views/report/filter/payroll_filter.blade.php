<div class="col-sm-12">
    <form action="" method="GET">
        <div class="row">
            <div class="form-group col-md-3">
                <label>Select Financial year : </label>
                <select class="form-control" name="financial_year" id="financial_year" required>
                    <option value="">Select Year</option>
                    @for($i =(2018-date('Y')); $i<2; $i++)
                        <option value="{{ date('Y')+$i }}-{{ date('Y')+$i+1 }}" 
                            {{ Request::get('financial_year') == (date('Y')+$i)."-".(date('Y')+$i+1) ? 'selected':'' }}
                        >
                            {{ date('Y')+$i }}-{{ date('Y')+$i+1 }} 
                        </option>
                    @endfor
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Pay Month</label>
                <select name="pay_month" id="pay_month" class="form-control">
                    <option value="">Select Month</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ date('F', mktime(0, 0, 0, $m, 1)) }}" {{ Request::get('pay_month')== date('F', mktime(0, 0, 0, $m, 1)) ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Status</label>
                <select name="status[]" id="status" class="form-control" multiple="multiple">
                    @foreach($status_data as $status)
                        <option value="{{ $status }}" {{ Request::get('status') && in_array($status,Request::get('status')) ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Employee Payroll Id</label>
                <input type="text" placeholder="Employee Payroll Id" id="employee_uniq_id" name="employee_uniq_id" value="{{ Request::get('employee_uniq_id') ?? '' }}">
            </div>

            <div class="form-group col-md-9">
                <label>Salary Group</label>
                <select name="salary_group[]" id="salary_group" class="form-control" multiple="multiple">
                    @foreach(\App\SalaryGroup::all() as $salary_group)
                        <option value="{{ $salary_group->salary_id }}" {{ Request::get('salary_group') && in_array($salary_group->salary_id,Request::get('salary_group')) ? 'selected' : '' }}>{{ $salary_group->group_name }}</option>
                    @endforeach
                </select>
            </div>
            @if (App\Helpers\PermissionHelper::check(["reports-payroll-salary-component-view"], false))
                <div class="form-group col-md-9">
                    <label> Salary components</label>
                    <select name="salary_component[]" id="salary_component" class="form-control" multiple="multiple">
                        @foreach(\App\SalaryCompany::all() as $salary_component)
                        @if ($salary_component->comp_id == 24) @continue @endif
                            <option value="{{ $salary_component->comp_id }}" {{ Request::get('salary_component') && in_array($salary_component->comp_id,Request::get('salary_component')) ? 'selected' : '' }}>{{ $salary_component->comp_type .'-'.$salary_component->comp_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3" style="margin-top:40px">
                    <label>Select all</label>
                    <input type="checkbox" placeholder="Select all" id="salary_all" name="salary_all" {{ Request::get('salary_all') ? 'checked': '' }}>
                </div>
            @else
                <div class="form-group col-md-3"></div>
            @endif

            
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
<script src="{{ asset('js/BsMultiSelect.js') }}"></script>
<script>
    $(function(){
        $("#salary_group, #salary_component, #status").bsMultiSelect();
        // $("#salary_component").bsMultiSelect();
    });
</script>


@endpush