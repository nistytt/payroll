 <!-- Admin Side Nav -->
 <aside class="_adSide-nav">
    <div class="_adSide-nav-inner">
        <div class="_adSide-nav-logo">
            <a href="#"><img src="{{ asset('images/logo.png') }}" alt=""></a>
            <button class="_adSide-btn change" type="button">
                    <div class="bar bar-1"></div>
                    <div class="bar bar-2"></div>
                    <div class="bar bar-3"></div>
            </button>
        </div>
        <div class="_adSide-nav-navs">
            <ul class="_adSide-nav-ul">

                @if (App\Helpers\PermissionHelper::check(["dashboard-management","dashboard-employee"], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('dashboard','dashboard/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/dashboard.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Dashboard</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["dashboard-management"], false))
                                <li><a href="{{ route('dashboard.management') }}"> Management Dashboard</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["dashboard-upload"], false))
                                <li><a href="{{ route('dashboard.revisedupload') }}"> Upload Dashboard</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["dashboard-employee"], false))
                                <li><a href="{{ route('dashboard.employee') }}"> Bank Reconcilation Dashboard</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    "meter-reader-joining", "meter-reader-list-view", "meter-reader-list-edit",
                    "meter-reader-list-make-permanet", "meter-reader-list-deactive","meter-reader-file-upload",
                    "meter-reader-salary-history",
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('meter_reader','meter_reader/*','mr_csv_upload','meter-reader-salary-history') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/meter-reader.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Meter Reader</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["meter-reader-joining"], false))
                                <li><a href="{{ route('meter_reader.create') }}">Meter Reader Joining</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["meter-reader-list-view", "meter-reader-list-edit",
                                "meter-reader-list-make-permanet", "meter-reader-list-deactive"], false)
                            )
                                <li><a href="{{ route('meter_reader.index') }}">Meter Reader list</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["meter-reader-file-upload"], false))
                                <li><a href="{{ url('mr_csv_upload') }}">Meter Reader File Upload</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["meter-reader-salary-history"], false))
                                <li><a href="{{ url('meter-reader-salary-history') }}">Meter Reader salary history</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'employee-master-create',
                    'employee-master-list-view',
                    'employee-master-list-edit',
                    'employee-master-list-deactive',
                    'employee-master-file-upload',
                    'employee-master-salary-history',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('employee_master','employee_master/*','employee_csv_upload','employee-master-salary-history') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/employee-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Employee Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["employee-master-create"], false))
                                <li><a href="{{ route('employee_master.create') }}">Employee Master add</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'employee-master-list-view',
                                'employee-master-list-edit',
                                'employee-master-list-deactive'
                            ], false))
                                <li><a href="{{ route('employee_master.index') }}">Employee Master list</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["employee-master-file-upload"], false))
                                <li><a href="{{ url('employee_csv_upload') }}">Employee File Upload</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["employee-master-salary-history"], false))
                                <li><a href="{{ url('employee-master-salary-history') }}">Employee salary history</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check(["employee-search"], false))
                    <li>
                        <a href="{{ url('employee-search') }}" class="{{ Request::is('employee-search') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/employe-search.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Employee Search</span>
                        </a>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'pay-fixation-create',
                    'pay-fixation-list-edit'
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('payfixation','payfixation/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/employee-payfixation.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Employee Payfixation</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["pay-fixation-create"], false))
                                <li><a href="{{ route('payfixation.create') }}">Payfixation create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["pay-fixation-list-edit"], false))
                                <li><a href="{{ route('payfixation.index') }}">Payfixation list</a></li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'component-master-create',
                    'component-master-list-view',
                    'component-master-list-edit',
                    'component-master-list-deactive',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('component','component/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/component-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Component Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["component-master-create"], false))
                                <li><a href="{{ route('component.create') }}">Component create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'component-master-list-view',
                                'component-master-list-edit',
                                'component-master-list-deactive',
                            ], false))
                                <li><a href="{{ route('component.index') }}">Component list</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'office-master-create',
                    'office-master-list-view',
                    'office-master-list-edit',
                    'office-master-list-deactive',
                    'office-master-file-upload',
                ], false))
                    <li class="_ad-has-child">
                        <a href=""  class="{{ Request::is('office','office/*','office_csv_upload') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/office-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Office Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["office-master-create"], false))
                                <li><a href="{{ route('office.create') }}">Office create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'office-master-create',
                                'office-master-list-view',
                                'office-master-list-edit',
                                'office-master-list-deactive',
                                'office-master-file-upload',
                            ], false))
                                <li><a href="{{ route('office.index') }}">Office list</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["office-master-file-upload"], false))
                                <li><a href="{{ url('office_csv_upload') }}">Office File Upload</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'designation-master-create',
                    'designation-master-list-view',
                    'designation-master-list-edit',
                    'designation-master-list-deactive',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('designation','designation/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/designation-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Designation Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["designation-master-create"], false))
                                <li><a href="{{ route('designation.create') }}">Designation create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'designation-master-list-view',
                                'designation-master-list-edit',
                                'designation-master-list-deactive',
                            ], false))
                                <li><a href="{{ route('designation.index') }}">Designation list</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'salary-group-master-create',
                    'salary-group-master-list-view',
                    'salary-group-master-list-edit',
                    'salary-group-master-list-deactive',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('salary_group','salary_group/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/salary-group-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Salary Group Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["salary-group-master-create"], false))
                                <li><a href="{{ route('salary_group.create') }}">Salary Group create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'salary-group-master-list-view',
                                'salary-group-master-list-edit',
                                'salary-group-master-list-deactive',
                            ], false))
                                <li><a href="{{ route('salary_group.index') }}">Salary Group list</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'bank-master-create',
                    'bank-master-list-view',
                    'bank-master-list-edit',
                    'bank-master-list-deactive',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('bank','bank/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/bank-master.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Bank Master</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["bank-master-create"], false))
                                <li><a href="{{ route('bank.create') }}">Bank create</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check([
                                'bank-master-list-view',
                                'bank-master-list-edit',
                                'bank-master-list-deactive',
                            ], false))
                                <li><a href="{{ route('bank.index') }}">Bank list</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["bank-master-create"], false))
                                <li><a href="{{ route('bank.empAccountChange') }}">Employee Account Change</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    'payroll-upload',
                    'payroll-submit',
                    'payroll-approve-payroll',
                    'payroll-bank-upload-generation',
                    'payroll-bank-Reconciliation',
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('payroll','payroll/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/payroll-process.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Payroll Process</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["payroll-upload"], false))
                                <li><a href="{{ route('payroll.create') }}"> Payroll Upload </a> </li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["payroll-submit"], false))
                                <li><a href="{{ route('payroll.index') }}"> Payroll Submit <span class="_numBadge">{{ \App\PayrollUpload::whereNull('action')->where('status','U')->whereNull('action')->count() }}</span></a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["payroll-approve-payroll"], false))
                                <li><a href="{{ route('payroll.approve') }}"> Approve Payroll <span class="_numBadge">{{ \App\PayrollUpload::whereNotNull('action')->whereNull('bank_status')->where('action','!=','R')->count() }}</span></a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["payroll-bank-upload-generation"], false))
                                <li><a href="{{ route('payroll.bankUpload') }}"> Bank Upload Generation <span class="_numBadge">{{ \App\PayrollUpload::whereNotNull('action')->where('bank_status',1)->count() }}</span></a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["payroll-bank-Reconciliation"], false))
                                <li><a href="{{ route('payroll.reconcile') }}"> Bank Reconciliation 
                                    <span class="_numBadge">
                                        {{-- {{ 
                                            \App\PayrollUpload::where('bank_status',2)
                                            ->where(function($query){
                                                $query->where(function($query1){
                                                    $query1->whereNull('recon_sbi_file');
                                                    $query1->where('total_amount_uploaded_to_bank->only_sbi_paid','!=',0);

                                                });
                                                $query->orWhere(function($query1){
                                                    $query1->whereNull('recon_non_sbi_file');
                                                    $query1->where('total_amount_uploaded_to_bank->only_non_sbi_paid','!=',0);

                                                });
                                            })->count() 
                                        }} --}}
                                    </span></a></li>
                            @endif
                            
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check([
                    "reports-employee",
                    "reports-payroll",
                    "reports-payslip",
                    "reports-annual",
                    "reports-wage-card",
                ], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('report','report/*') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/report.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Reports</span>
                        </a>
                        <ul class="_ad-submenu">
                            @if (App\Helpers\PermissionHelper::check(["reports-employee"], false))
                                <li><a href="{{ route('report.employeeView') }}">Employee Report</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["reports-payroll"], false))
                                <li><a href="{{ route('report.payrollView') }}">Payroll Report</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["reports-payslip"], false))
                                <li><a href="{{ route('bank.empPayslip_bcits') }}">Employee Payslip Bcits</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["reports-payslip"], false))
                                <li><a href="{{ route('bank.empPayslip') }}">Employee Payslip Sujanix</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["reports-annual"], false))
                                <li><a href="{{ route('report.annualView') }}">Annual Report</a></li>
                            @endif
                            @if (App\Helpers\PermissionHelper::check(["reports-wage-card"], false))
                                <li><a href="{{ route('report.wageCard') }}">Wage Card Report</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (App\Helpers\PermissionHelper::check(["settings-all"], false))
                    <li class="_ad-has-child">
                        <a href="#" class="{{ Request::is('role','role/*','user','user/*','canDelete') ? '_ad-active' : '' }}">
                            <span class="_bB-icon"><img src="{{ asset('images/settings.png') }}" alt=""></span>
                            <span class="_ad-menu-text">Settings</span>
                        </a>
                        <ul class="_ad-submenu">
                            <li><a href="{{ route('role.create') }}">Create Role</a></li>
                            <li><a href="{{ route('role.show') }}">Role List</a></li>
                            <li><a href="{{ route('user.create') }}">Create User</a></li>
                            <li><a href="{{ route('user.show') }}">User List</a></li>
                            <li><a href="{{ route('payroll.canDelete') }}"> Payroll Upload Delete </a></li>
                        </ul>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</aside>