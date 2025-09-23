<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Joining Form | Sujanix</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <!-- CSS -->
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css" integrity="sha256-bLNUHzSMEvxBhoysBE7EXYlIrmo7+n7F4oJra1IgOaM=" crossorigin="anonymous" />
</head>

<body>
    <!-- Begin: Main -->
    <main class="_bg-offwhite">
        <header class="_joiningHeader">
            <div class="container-fluid">
                <div class="_jHeader-inner row">
                    <div class="col-12 text-center">
                    <a href="{{ url('/') }}" class="_jLogo"><img src="images/logo-dark.png" alt=""></a>
                    </div>
                </div>
            </div>
        </header>

        <section class="_sectionPadding _jForm-container">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 col-md-12 mx-auto _joining-col">
                        <!-- Admin Body Header -->
                        <div class="_adHead text-center">
                            <h2 class="_ad-title">Joining Form</h2>
                        </div>

                        <form action="{{ url('joining-form') }}" method="POST" enctype='multipart/form-data' class="_card _p-0">
                            @csrf
                            <!-- Form Block Begin  -->
                            <div class="_formBlock">
                                <div class="_formBlock-head">Employee Personal Details Form</div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="_dForm">
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Name of the Applicant/Employee</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_name" required value="{{ old('emp_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mobile No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control"  name="emp_contact_number"  value="{{ old('emp_contact_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Date of Birth</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" data-provide="datepicker" data-date-format="dd-mm-yyyy" autocomplete="off" class="form-control" name="emp_dob"  value="{{ old('emp_dob') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Gender</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <div class="_d-radioList">
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_gender" value="male" {{ old('emp_gender') == 'male' ? 'checked' : ''}}> Male
                                                            <span></span>
                                                        </label>
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_gender" value="female" {{ old('emp_gender') == 'female' ? 'checked' : ''}}> Female
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Blood Group</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <select name="emp_blood_group" id="emp_blood_group" class="form-control">
                                                        <option value=""></option>
                                                        <option value="A+" {{ old('emp_blood_group') == 'A+' ? 'selected' : ''}}>A+</option>
                                                        <option value="A-" {{ old('emp_blood_group') == 'A-' ? 'selected' : ''}}>A-</option>
                                                        <option value="B+" {{ old('emp_blood_group') == 'B+' ? 'selected' : ''}}>B+</option>
                                                        <option value="B-" {{ old('emp_blood_group') == 'B-' ? 'selected' : ''}}>B-</option>
                                                        <option value="O+" {{ old('emp_blood_group') == 'O+' ? 'selected' : ''}}>O+</option>
                                                        <option value="O-" {{ old('emp_blood_group') == 'O-' ? 'selected' : ''}}>O-</option>
                                                        <option value="AB+" {{ old('emp_blood_group') == 'AB+' ? 'selected' : ''}}>AB+</option>
                                                        <option value="AB-" {{ old('emp_blood_group') == 'AB-' ? 'selected' : ''}}>AB-</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mail-Id</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="email" class="form-control" name="emp_mail_id"  value="{{ old('emp_mail_id') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Aadhar Card No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_aadhar_number" id="emp_aadhar_number" required  value="{{ old('emp_aadhar_number') }}">

                                                    @error('emp_aadhar_number')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Bank Account Number(SBI)</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_bank_acc_number"  value="{{ old('emp_bank_acc_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">IFSC Code</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_bank_ifsc_code"  value="{{ old('emp_bank_ifsc_code') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Branch name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_bank_branch_name"  value="{{ old('emp_bank_branch_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Passport NO/Driving License No/Pan Card</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_pan_number" id="emp_pan_number" required value="{{ old('emp_pan_number') }}">

                                                    @error('emp_pan_number')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror                                        </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">No/Other</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Source/Name of Person reffered BCITS with</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_prof_ref_name" value="{{ old('emp_prof_ref_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Contact No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_prof_ref_number" value="{{ old('emp_prof_ref_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Parmanent</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Address with Pin Code</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_add_line_one"  value="{{ old('emp_add_line_one') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Tel No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="" >
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mobile No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Current</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Address with Pin Code</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_add_line_one" value="{{ old('emp_add_line_one') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Tel No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mobile No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Family Details</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Father's Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_father_name"  value="{{ old('emp_father_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Contact Number</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_father_number" value="{{ old('emp_father_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Occupation</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_father_occupation" value="{{ old('emp_father_occupation') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mother's Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_mother_name" value="{{ old('emp_mother_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Contact Number</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_mother_number" value="{{ old('emp_mother_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Occupation</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_mother_occupation" value="{{ old('emp_mother_occupation') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Other's Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Contact Number</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Occupation</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Emergency Contact Person</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_emerg_name" value="{{ old('emp_emerg_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Relationship</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_emerg_rship" value="{{ old('emp_emerg_rship') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mobile Number</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_emerg_number" value="{{ old('emp_emerg_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Email</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_emerg_email" value="{{ old('emp_emerg_email') }}">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Form Block Begin  -->
                            <div class="_formBlock">
                                <div class="_formBlock-head">Academic Details</div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-10">
                                        <div class="_dForm">
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Academic record - Xth Details</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Regular</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <div class="_d-radioList">
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_tenth_regular" value="yes" {{ old('emp_tenth_regular') == 'yes' ? 'checked' : ''}}> Yes
                                                            <span></span>
                                                        </label>
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_tenth_regular" value="no" {{ old('emp_tenth_regular') == 'no' ? 'checked' : ''}}> No
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Institute Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_tenth_inst" value="{{ old('emp_tenth_inst') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Year Of Passing</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_tenth_year" value="{{ old('emp_tenth_year') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Percentage Details</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_tenth_percent" value="{{ old('emp_tenth_percent') }}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Academic record - XIIth Details</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Regular</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <div class="_d-radioList">
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_twelth_regular" value="yes" {{ old('emp_twelth_regular') == 'yes' ? 'checked' : ''}}> Yes
                                                            <span></span>
                                                        </label>
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_twelth_regular" value="no" {{ old('emp_twelth_regular') == 'no' ? 'checked' : ''}}> No
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Institute Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_twelth_inst" value="{{ old('emp_twelth_inst') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Year Of Passing</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_twelth_year" value="{{ old('emp_twelth_year') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Percentage Details</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_twelth_percent" value="{{ old('emp_twelth_percent') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Academic record - Bachelors</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Regular</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <div class="_d-radioList">
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_degree_regular" value="yes" {{ old('emp_degree_regular') == 'yes' ? 'checked' : ''}}> Yes
                                                            <span></span>
                                                        </label>
                                                        <label class="_d-radio">
                                                            <input type="radio" name="emp_degree_regular" value="no" {{ old('emp_degree_regular') == 'no' ? 'checked' : ''}}> No
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Institute Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_degree_inst" value="{{ old('emp_degree_inst') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Year Of Passing</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_degree_year" value="{{ old('emp_degree_year') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Percentage Details</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_degree_percent" value="{{ old('emp_degree_percent') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Additional Qualification</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_addnl_qual" value="{{ old('emp_addnl_qual') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">If Experienced</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_exp_org_name" value="{{ old('emp_exp_org_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Address of the Organization</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Designation</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_exp_desg" value="{{ old('emp_exp_desg') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">No of Year Experiance</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_exp_years" value="{{ old('emp_exp_years') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Contact person for verification with No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">Professional References</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Name</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_prof_ref_name" value="{{ old('emp_prof_ref_name') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Mobile No</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_prof_ref_number" value="{{ old('emp_prof_ref_number') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Occupation</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control" name="emp_prof_ref_occup" value="{{ old('emp_prof_ref_occup') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group">
                                                <p class="_text-ornage-2">I certify that the above stated statements are true to the best if my knowledge</p>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Place</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Date</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" data-provide="datepicker" data-date-format="dd-mm-yyyy" autocomplete="off" class="form-control" name="emp_doj" value="{{ old('emp_doj') }}">
                                                </div>
                                            </div>
                                            <!-- Form Group  -->
                                            <div class="form-group row">
                                                <div class="col-md-4 _dForm-col-lft">
                                                    <label class="_dLabel">Signature</label>
                                                </div>
                                                <div class="col-md-8 _dForm-col-right">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Block Begin  -->
                            <div class="_formBlock">
                                <div class="_formBlock-head">Documents to be attached</div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="_dForm">
                                            <div class="_card">
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Resume</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="resume_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Address proof - Permanent & temporary</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="add_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Photo ID Proof – Pan Card/Driving License</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="pan_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Xerox copy of Aadhar Card</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="aadahar_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Academic Mark Sheets</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="mk_sheet_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                {{-- <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title"> SBI Account Details (Passbook Xerox)</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Print copy of UAN card (if PF is applicable)</span></div>
                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="uan_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Offer Letter & Release Letter of Previous company</span></div>

                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="offer_lealese" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- List -->
                                                <div class="_d-checkList-2 row">
                                                    <div class="col-md-6"> <span class="_d-list-title">Payslips of last three month</span></div>

                                                    <div class="col-md-6">
                                                        <div class="col-1 _checkBox-col">
                                                            <label class="_cus-checkbox">
                                                                <input type="checkbox" name="payslip_chk" value="1">
                                                                <span></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- <div class="col-lg-4"></div> --}}
                                    <div class="col-lg-12">
                                        <div class="_btn-div text-center _mB-30">
                                            <button type="submit" class="btn _btn _btn-small">Submit</button>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </form>
                    </div>
                </div>
            </div>


        </section>


   </main>


    <!-- Jquery-->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/wow.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.js" integrity="sha256-JIBDRWRB0n67sjMusTy4xZ9L09V8BINF0nd/UUUOi48=" crossorigin="anonymous"></script>
    <script src="js/custom.js"></script>
    <script>
        // Add the following code if you want the name of the file appear on select
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>
</body>

</html>