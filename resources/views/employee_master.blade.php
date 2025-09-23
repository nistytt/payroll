@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Employee master</h2>                   
    </div>
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <form action="" class="_dForm">
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Employee ID</label>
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
                            <select name="" id="" class="form-control">
                                <option value="1"></option>
                                <option value="2">Designation</option>
                                <option value="3">Designation</option>
                                <option value="4">Designation</option>
                            </select>
                        </div>    
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Project Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Employee Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of joining</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control datepicker" data-provide="datepicker" data-date-format="dd-mm-yyyy">
                        </div>    
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Mobile Number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Email Id</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="email" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of birth</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                             <input type="text" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy">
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
                                    <input type="radio" name="example-1" value="1"> Male
                                    <span></span>
                                </label>
                                <label class="_d-radio">
                                    <input type="radio" name="example-1" value="2"> Female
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
                            <select name="" id="" class="form-control">
                                <option value="1"></option>
                                <option value="2">A+</option>
                                <option value="3">A-</option>
                                <option value="4">B+</option>
                                <option value="4">B-</option>
                                <option value="4">O+</option>
                                <option value="4">O-</option>
                                <option value="4">AB+</option>
                                <option value="4">AB-</option>
                            </select>
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Marital status</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Aadhar number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Pan number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Address line 2</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Fathers name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Mothers name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Bank Account No.</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Bank Branch Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Emergency Contact Person</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Educational Quaification</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">First Time Employment </label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Name of Previous Organisation</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">No. of years experienced</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Last Drawn Salary</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">UAN No</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">ESI no</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Trouser Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Shirt Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Shoe Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of cessation</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy">
                        </div>    
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Employee status</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control">
                        </div>    
                    </div>
                    <div class="text-left">
                        <button href="#" class="btn _btn _btn-small">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->
                        
</div>
@endsection
