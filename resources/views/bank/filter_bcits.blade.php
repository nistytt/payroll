<div class="col-sm-12">
    <form action="{{ route('bank.empPayslipDownload_bcits') }}" method="GET">
        <div class="row">
            <div class="form-group col-md-3">
                <label>Employee Payroll Id</label>
                <input type="text" placeholder="Employee Payroll Id" id="payroll_id" name="payroll_id" value="{{ Request::get('payroll_id') ?? null }}">
            </div>

            
            <div class="form-group col-md-3">
                <label>Employee Office</label>
                <select name="emp_office_id" id="emp_office_id" class="form-control">
                    <option value="">Select Employee Office</option>
                    @foreach(\App\Office::all() as $office)
                        <option value="{{ $office->emp_office_id }}" {{ Request::get('emp_office_id')== $office->emp_office_id ? 'selected' : '' }}>{{ $office->emp_office_name }}</option>
                    @endforeach
                </select>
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
                <label>Pay Month</label>
                <select name="pay_month[]" id="pay_month" class="form-control" multiple>
                    {{-- <option value="">Select Month</option> --}}
                    @foreach (range(1, 12) as $m)
                        <option value="{{ date('F', mktime(0, 0, 0, $m, 1)) }}" {{ Request::get('pay_month') && in_array(date('F', mktime(0, 0, 0, $m, 1)),Request::get('pay_month')) ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label>Pay Year</label>
                <select class="form-control" name="pay_year" id="pay_year" required>
                    <option value="">Select Year</option>
                    @for($i =2018; $i<=date('Y')+1; $i++)
                        <option value="{{ $i }}" {{ Request::get('pay_year')== $i ? 'selected' : '' }}> {{ $i }} </option>
                    @endfor
                </select>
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
<script src="{{ asset('js/BsMultiSelect.js') }}"></script>
<script>
    $(function(){
        $("#pay_month").bsMultiSelect();
    });
</script>


@endpush