demoApp.controller('meterreaderjoiningcontroller', function($scope, $http, $compile, $timeout, $location) {
	$scope.designation_lists = [];
	$scope.salary_group = [];
	$scope.payroll_id = "";
	$scope.office_lists = [];
	$scope.emp_list = {};
	$scope.emp_chklist_details = [];
	$scope.header_title = "";
	$scope.project_lists = [];
	$scope.mode = 'create';
	$scope.error_msg = [];
	$scope.aadhar_error_msg = "";
	$scope.exist_id = null;
	$scope.BaseUrl = null;
	$scope.init = function() {
		console.log('angular loaded!');
		$scope.BaseUrl = BaseUrl;
		$scope.designation_lists = designation_lists;
		$scope.salary_group = salary_group;
		$scope.payroll_id = payroll_id;
		$scope.office_lists = office_lists;
		$scope.emp_chklist_details = emp_chklist_details;
		$scope.header_title = header_title;
		$scope.project_lists = project_lists;
		/*console.log(designation_lists);
		console.log(salary_group);
		console.log(payroll_id);
		console.log(office_lists);
		console.log(emp_chklist_details);
		console.log(project_lists);
		console.log(emp_chklist_details);*/
		if(emp_list.employee_uniq_id) {
			if(emp_list.emp_dob) {
				emp_list.emp_dob = new Date(emp_list.emp_dob.split('-').reverse().join('-'));
			}
			if(emp_list.emp_doj) {
				emp_list.emp_doj = new Date(emp_list.emp_doj.split('-').reverse().join('-'));
			}
			$scope.emp_list = emp_list;
			$scope.emp_list.salary_group_id = parseInt($scope.emp_list.salary_group_id);
			$scope.mode = 'edit';

			angular.forEach($scope.emp_chklist_details, function (value, key) { 
                if(value.emp_doc_name == 'resume') {
					$scope.emp_list.resume_chk = true;
				} else if(value.emp_doc_name == 'address proof') {
					$scope.emp_list.add_chk = true;
				} else if(value.emp_doc_name == 'pan/driving card') {
					$scope.emp_list.pan_chk = true;
				} else if(value.emp_doc_name == 'aadhar card') {
					$scope.emp_list.aadahar_chk = true;
				} else if(value.emp_doc_name == 'academic mark sheet') {
					$scope.emp_list.mk_sheet_chk = true;
				} else if(value.emp_doc_name == 'uan card') {
					$scope.emp_list.uan_chk = true;
				} else if(value.emp_doc_name == 'offer') {
					$scope.emp_list.offer_lealese = true;
				} else if(value.emp_doc_name == 'pay sleep') {
					$scope.emp_list.payslip_chk = true;
				} else if(value.emp_doc_name == 'esi form 1') {
					$scope.emp_list.from_1_chk = true;
				} else if(value.emp_doc_name == 'epf form 2') {
					$scope.emp_list.from_2_chk = true;
				} else if(value.emp_doc_name == 'epf form 11') {
					$scope.emp_list.from_11_chk = true;
				} else if(value.emp_doc_name == 'Character certificate') {
					$scope.emp_list.char_cert_chk = true;
				} else if(value.emp_doc_name == 'photograph') {
					$scope.emp_list.photo_chk = true;
				}
			});
		} else {
			$scope.emp_list = {
				created_at: null,
				deleted_at: null,
				desig_id: null,
				emp_aadhar_number: null,
				emp_add_line_one: null,
				emp_add_line_two: null,
				emp_addnl_qual: null,
				emp_bank_acc_number: null,
				emp_bank_branch_name: null,
				emp_bank_ifsc_code: null,
				emp_blood_group: null,
				emp_code: null,
				emp_contact_number: null,
				emp_date_cesation: null,
				emp_degree_inst: null,
				emp_degree_percent: null,
				emp_degree_regular: null,
				emp_degree_year: null,
				emp_dob: null,
				emp_doj: null,
				emp_emerg_email: null,
				emp_emerg_name: null,
				emp_emerg_number: null,
				emp_emerg_rship: null,
				emp_esic_no: null,
				emp_exp_desg: null,
				emp_exp_org_exp: null,
				emp_exp_org_name: null,
				emp_exp_years: null,
				emp_father_name: null,
				emp_father_number: null,
				emp_father_occupation: null,
				emp_first_emp_status: null,
				emp_flag: null,
				emp_gender: null,
				emp_id: null,
				emp_is_meter_reader: null,
				emp_last_drwn_salary: null,
				emp_mail_id: null,
				emp_marital_status: null,
				emp_mother_name: null,
				emp_mother_number: null,
				emp_mother_occupation: null,
				emp_name: null,
				emp_pan_number: null,
				emp_passbook_image: null,
				emp_prev_org_name: null,
				emp_prof_ref_name: null,
				emp_prof_ref_number: null,
				emp_prof_ref_occup: null,
				emp_ref_name: null,
				emp_ref_number: null,
				emp_shoe_sz: null,
				emp_shrt_sz: null,
				emp_status: null,
				emp_tenth_inst: null,
				emp_tenth_percent: null,
				emp_tenth_regular: null,
				emp_tenth_year: null,
				emp_trou_sz: null,
				emp_twelth_inst: null,
				emp_twelth_percent: null,
				emp_twelth_regular: null,
				emp_twelth_year: null,
				emp_uan_no: null,
				emp_years_exp: null,
				employee_uniq_id: null,
				is_sbi_account: null,
				office_id: null,
				salary_group_id: null,
				updated_at: null,
				resume_chk: null,
				add_chk: null,
				pan_chk: null,
				aadahar_chk: null,
				mk_sheet_chk: null,
				uan_chk: null,
				offer_lealese: null,
				payslip_chk: null,
				from_1_chk: null,
				from_2_chk: null,
				from_11_chk: null,
				char_cert_chk: null,
				photo_chk: null
			};
			$scope.mode = 'create';
		}
	}
	$scope.submitForm = function() {
		if($scope.mode=='create') {
			var jsonCall = $http({
				method: 'POST',
				url:'store',
				data: $.param({
					'created_at': $scope.emp_list.created_at,
					'deleted_at': $scope.emp_list.deleted_at,
					'desig_id': $scope.emp_list.desig_id,
					'emp_aadhar_number': $scope.emp_list.emp_aadhar_number,
					'emp_add_line_one': $scope.emp_list.emp_add_line_one,
					'emp_add_line_two': $scope.emp_list.emp_add_line_two,
					'emp_addnl_qual': $scope.emp_list.emp_addnl_qual,
					'emp_bank_acc_number': $scope.emp_list.emp_bank_acc_number,
					'emp_bank_branch_name': $scope.emp_list.emp_bank_branch_name,
					'emp_bank_ifsc_code': $scope.emp_list.emp_bank_ifsc_code,
					'emp_blood_group': $scope.emp_list.emp_blood_group,
					'emp_code': $scope.emp_list.emp_code,
					'emp_contact_number': $scope.emp_list.emp_contact_number,
					'emp_date_cesation': $scope.emp_list.emp_date_cesation,
					'emp_degree_inst': $scope.emp_list.emp_degree_inst,
					'emp_degree_percent': $scope.emp_list.emp_degree_percent,
					'emp_degree_regular': $scope.emp_list.emp_degree_regular,
					'emp_degree_year': $scope.emp_list.emp_degree_year,
					'emp_dob': $scope.emp_list.emp_dob,
					'emp_doj': $scope.emp_list.emp_doj,
					'emp_emerg_email': $scope.emp_list.emp_emerg_email,
					'emp_emerg_name': $scope.emp_list.emp_emerg_name,
					'emp_emerg_number': $scope.emp_list.emp_emerg_number,
					'emp_emerg_rship': $scope.emp_list.emp_emerg_rship,
					'emp_esic_no': $scope.emp_list.emp_esic_no,
					'emp_exp_desg': $scope.emp_list.emp_exp_desg,
					'emp_exp_org_exp': $scope.emp_list.emp_exp_org_exp,
					'emp_exp_org_name': $scope.emp_list.emp_exp_org_name,
					'emp_exp_years': $scope.emp_list.emp_exp_years,
					'emp_father_name': $scope.emp_list.emp_father_name,
					'emp_father_number': $scope.emp_list.emp_father_number,
					'emp_father_occupation': $scope.emp_list.emp_father_occupation,
					'emp_first_emp_status': $scope.emp_list.emp_first_emp_status,
					'emp_flag': $scope.emp_list.emp_flag,
					'emp_gender': $scope.emp_list.emp_gender,
					'emp_id': $scope.emp_list.emp_id,
					'emp_is_meter_reader': $scope.emp_list.emp_is_meter_reader,
					'emp_last_drwn_salary': $scope.emp_list.emp_last_drwn_salary,
					'emp_mail_id': $scope.emp_list.emp_mail_id,
					'emp_mother_name': $scope.emp_list.emp_mother_name,
					'emp_mother_number': $scope.emp_list.emp_mother_number,
					'emp_mother_occupation': $scope.emp_list.emp_mother_occupation,
					'emp_name': $scope.emp_list.emp_name,
					'emp_pan_number': $scope.emp_list.emp_pan_number,
					'emp_passbook_image': $scope.emp_list.emp_passbook_image,
					'emp_prev_org_name': $scope.emp_list.emp_prev_org_name,
					'emp_prof_ref_name': $scope.emp_list.emp_prof_ref_name,
					'emp_prof_ref_number': $scope.emp_list.emp_prof_ref_number,
					'emp_prof_ref_occup': $scope.emp_list.emp_prof_ref_occup,
					'emp_ref_name': $scope.emp_list.emp_ref_name,
					'emp_ref_number': $scope.emp_list.emp_ref_number,
					'emp_shoe_sz': $scope.emp_list.emp_shoe_sz,
					'emp_shrt_sz': $scope.emp_list.emp_shrt_sz,
					'emp_status': $scope.emp_list.emp_status,
					'emp_tenth_inst': $scope.emp_list.emp_tenth_inst,
					'emp_tenth_percent': $scope.emp_list.emp_tenth_percent,
					'emp_tenth_regular': $scope.emp_list.emp_tenth_regular,
					'emp_tenth_year': $scope.emp_list.emp_tenth_year,
					'emp_trou_sz': $scope.emp_list.emp_trou_sz,
					'emp_twelth_inst': $scope.emp_list.emp_twelth_inst,
					'emp_twelth_percent': $scope.emp_list.emp_twelth_percent,
					'emp_twelth_regular': $scope.emp_list.emp_twelth_regular,
					'emp_twelth_year': $scope.emp_list.emp_twelth_year,
					'emp_uan_no': $scope.emp_list.emp_uan_no,
					'emp_years_exp': $scope.emp_list.emp_years_exp,
					'employee_uniq_id': $scope.emp_list.employee_uniq_id,
					'is_sbi_account': $scope.emp_list.is_sbi_account,
					'office_id': $scope.emp_list.office_id,
					'salary_group_id': $scope.emp_list.salary_group_id,
					'updated_at': $scope.emp_list.updated_at,
					'resume_chk': $scope.emp_list.resume_chk,
					'add_chk': $scope.emp_list.add_chk,
					'pan_chk': $scope.emp_list.pan_chk,
					'aadahar_chk': $scope.emp_list.aadahar_chk,
					'mk_sheet_chk': $scope.emp_list.mk_sheet_chk,
					'uan_chk': $scope.emp_list.uan_chk,
					'offer_lealese': $scope.emp_list.offer_lealese,
					'payslip_chk': $scope.emp_list.payslip_chk,
					'from_1_chk': $scope.emp_list.from_1_chk,
					'from_2_chk': $scope.emp_list.from_2_chk,
					'from_11_chk': $scope.emp_list.from_11_chk,
					'char_cert_chk': $scope.emp_list.char_cert_chk,
					'photo_chk': $scope.emp_list.photo_chk
				}),
				//data:$scope.emp_list,
				headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}
			});
			jsonCall.success(function(data, status, headers, config) {
				if(data.status==1) {
					window.location.href=BaseUrl+"/meter_reader/successTohome/success/Employee_save_successfully" ;
				} else {
					if(data.error_arr) {
						$scope.error_msg = data.error_arr;
					}
					if(data.emp_id) {
						$scope.exist_id = data.emp_id;
					}
				}
			});
			jsonCall.error(function(data, status, headers, config) {
				console.log(data);
			});
		} else if($scope.mode=='edit') {
			var jsonCall = $http({
				method: 'POST',
				url:'update',
				data: $.param({
					'created_at': $scope.emp_list.created_at,
					'deleted_at': $scope.emp_list.deleted_at,
					'desig_id': $scope.emp_list.desig_id,
					'emp_aadhar_number': $scope.emp_list.emp_aadhar_number,
					'emp_add_line_one': $scope.emp_list.emp_add_line_one,
					'emp_add_line_two': $scope.emp_list.emp_add_line_two,
					'emp_addnl_qual': $scope.emp_list.emp_addnl_qual,
					'emp_bank_acc_number': $scope.emp_list.emp_bank_acc_number,
					'emp_bank_branch_name': $scope.emp_list.emp_bank_branch_name,
					'emp_bank_ifsc_code': $scope.emp_list.emp_bank_ifsc_code,
					'emp_blood_group': $scope.emp_list.emp_blood_group,
					'emp_code': $scope.emp_list.emp_code,
					'emp_contact_number': $scope.emp_list.emp_contact_number,
					'emp_date_cesation': $scope.emp_list.emp_date_cesation,
					'emp_degree_inst': $scope.emp_list.emp_degree_inst,
					'emp_degree_percent': $scope.emp_list.emp_degree_percent,
					'emp_degree_regular': $scope.emp_list.emp_degree_regular,
					'emp_degree_year': $scope.emp_list.emp_degree_year,
					'emp_dob': $scope.emp_list.emp_dob,
					'emp_doj': $scope.emp_list.emp_doj,
					'emp_emerg_email': $scope.emp_list.emp_emerg_email,
					'emp_emerg_name': $scope.emp_list.emp_emerg_name,
					'emp_emerg_number': $scope.emp_list.emp_emerg_number,
					'emp_emerg_rship': $scope.emp_list.emp_emerg_rship,
					'emp_esic_no': $scope.emp_list.emp_esic_no,
					'emp_exp_desg': $scope.emp_list.emp_exp_desg,
					'emp_exp_org_exp': $scope.emp_list.emp_exp_org_exp,
					'emp_exp_org_name': $scope.emp_list.emp_exp_org_name,
					'emp_exp_years': $scope.emp_list.emp_exp_years,
					'emp_father_name': $scope.emp_list.emp_father_name,
					'emp_father_number': $scope.emp_list.emp_father_number,
					'emp_father_occupation': $scope.emp_list.emp_father_occupation,
					'emp_first_emp_status': $scope.emp_list.emp_first_emp_status,
					'emp_flag': $scope.emp_list.emp_flag,
					'emp_gender': $scope.emp_list.emp_gender,
					'emp_id': $scope.emp_list.emp_id,
					'emp_is_meter_reader': $scope.emp_list.emp_is_meter_reader,
					'emp_last_drwn_salary': $scope.emp_list.emp_last_drwn_salary,
					'emp_mail_id': $scope.emp_list.emp_mail_id,
					'emp_mother_name': $scope.emp_list.emp_mother_name,
					'emp_mother_number': $scope.emp_list.emp_mother_number,
					'emp_mother_occupation': $scope.emp_list.emp_mother_occupation,
					'emp_name': $scope.emp_list.emp_name,
					'emp_pan_number': $scope.emp_list.emp_pan_number,
					'emp_passbook_image': $scope.emp_list.emp_passbook_image,
					'emp_prev_org_name': $scope.emp_list.emp_prev_org_name,
					'emp_prof_ref_name': $scope.emp_list.emp_prof_ref_name,
					'emp_prof_ref_number': $scope.emp_list.emp_prof_ref_number,
					'emp_prof_ref_occup': $scope.emp_list.emp_prof_ref_occup,
					'emp_ref_name': $scope.emp_list.emp_ref_name,
					'emp_ref_number': $scope.emp_list.emp_ref_number,
					'emp_shoe_sz': $scope.emp_list.emp_shoe_sz,
					'emp_shrt_sz': $scope.emp_list.emp_shrt_sz,
					'emp_status': $scope.emp_list.emp_status,
					'emp_tenth_inst': $scope.emp_list.emp_tenth_inst,
					'emp_tenth_percent': $scope.emp_list.emp_tenth_percent,
					'emp_tenth_regular': $scope.emp_list.emp_tenth_regular,
					'emp_tenth_year': $scope.emp_list.emp_tenth_year,
					'emp_trou_sz': $scope.emp_list.emp_trou_sz,
					'emp_twelth_inst': $scope.emp_list.emp_twelth_inst,
					'emp_twelth_percent': $scope.emp_list.emp_twelth_percent,
					'emp_twelth_regular': $scope.emp_list.emp_twelth_regular,
					'emp_twelth_year': $scope.emp_list.emp_twelth_year,
					'emp_uan_no': $scope.emp_list.emp_uan_no,
					'emp_years_exp': $scope.emp_list.emp_years_exp,
					'employee_uniq_id': $scope.emp_list.employee_uniq_id,
					'is_sbi_account': $scope.emp_list.is_sbi_account,
					'office_id': $scope.emp_list.office_id,
					'salary_group_id': $scope.emp_list.salary_group_id,
					'updated_at': $scope.emp_list.updated_at,
					'resume_chk': $scope.emp_list.resume_chk,
					'add_chk': $scope.emp_list.add_chk,
					'pan_chk': $scope.emp_list.pan_chk,
					'aadahar_chk': $scope.emp_list.aadahar_chk,
					'mk_sheet_chk': $scope.emp_list.mk_sheet_chk,
					'uan_chk': $scope.emp_list.uan_chk,
					'offer_lealese': $scope.emp_list.offer_lealese,
					'payslip_chk': $scope.emp_list.payslip_chk,
					'from_1_chk': $scope.emp_list.from_1_chk,
					'from_2_chk': $scope.emp_list.from_2_chk,
					'from_11_chk': $scope.emp_list.from_11_chk,
					'char_cert_chk': $scope.emp_list.char_cert_chk,
					'photo_chk': $scope.emp_list.photo_chk
				}),
				headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}
			});
			jsonCall.success(function(data, status, headers, config) {
				if(data.status==1) {
					window.location.href=BaseUrl+"/meter_reader/successTohome/success/Meter_reader_Updated_Successfully";
				} else if(data.status==2) {
					window.location.href=BaseUrl+"/meter_reader/successTohome/error/Unable_to_update";
				} else if(data.status==0) {
					if(data.error_arr) {
						$scope.error_msg = data.error_arr;
					}
					if(data.emp_id) {
						$scope.exist_id = data.emp_id;
					}
				}
			});
			jsonCall.error(function(data, status, headers, config) {
				console.log(data);
			});
		}
	}
	$scope.AadharCheck = function() {
		if($scope.mode=='edit' && $scope.emp_list.emp_aadhar_number) {
			var jsonCall = $http({
				method: 'POST',
				url:'aadharCheck',
				data: $.param({
					'emp_aadhar_number': $scope.emp_list.emp_aadhar_number,
				}),
				headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}
			});
			jsonCall.success(function(data, status, headers, config) {
				if(data.status==0) {
					$scope.aadhar_error_msg = "* Same Aadhar in use with other employee";
				} else {
					$scope.aadhar_error_msg = "";
				}
			});
			jsonCall.error(function(data, status, headers, config) {
				console.log(data);
			});
		}
	}
});