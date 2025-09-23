@if(!empty(session('error_arr')))
    <div class="alert alert-danger">
        <p><strong>Opps Something went wrong</strong></p>
        <ul>
        @foreach (session('error_arr') as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif
{{-- @dd($errors->all(),session('emp_id')) --}}
@if (session('emp_id') != null)
    <div class="alert alert-danger">
        <ul>
            <li>Click here to view the employee 
                <a href="{{ route('employee_master.edit',['employee_master'=> session('emp_id')]) }}" target="_blank">
                    <button type="button" style="padding:6px" class="btn btn-primary btn-sm"> View </button> 
                </a>
            </li>
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{session('error')}}</div>
@endif