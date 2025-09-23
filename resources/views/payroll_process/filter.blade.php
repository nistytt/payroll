<div class="col-sm-12">
    <form action="" method="GET">
        <div class="row">
            {{-- <div class="form-group col-md-3">
                <label>Date From</label>
                <input type="text" placeholder="yyyy-mm-dd" id="date_from" name="date_from" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ Request::get('date_from') ?? null }}">
            </div>
            <div class="form-group col-md-3">
                <label>Date To</label>
                <input type="text" placeholder="yyyy-mm-dd" id="date_to" name="date_to" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ Request::get('date_to') ?? null }}">
            </div> --}}

            <div class="form-group col-md-3">
                <label>Financial Year</label>
                <select class="form-control" name="pay_year" id="pay_year">
                    <option value="">Select Year</option>
                    @for($i =2018; $i<=date('Y')+1; $i++)
                        <option value="{{ $i."-".($i+1) }}" {{ Request::get('pay_year')== $i."-".($i+1) ? 'selected' : '' }}> {{ $i."-".($i+1) }} </option>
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
                <label>Salary Group</label>
                <select name="salary_group" id="salary_group" class="form-control">
                    <option value="">Select Salary Group</option>
                    @foreach(\App\SalaryGroup::all() as $salary_group)
                        <option value="{{ $salary_group->salary_id }}" {{ Request::get('salary_group')== $salary_group->salary_id ? 'selected' : '' }}>{{ $salary_group->group_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3" style="margin-top: auto;">
                <label>&nbsp;&nbsp;</label>
                <button type="submit" class="btn _btn" id="search_btn">Search</button>
            </div>
            <div class="form-group col-md-3" style="margin-top: auto;">
                <label>&nbsp;&nbsp;</label>
                <a href="{{ route(Route::currentRouteName()) }}" class="btn _btn" >Reset Filter</a>
            </div>
        </div>
    </form>
</div>