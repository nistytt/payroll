<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblEmployeeMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_employee_master', function (Blueprint $table) {
            $table->bigIncrements('emp_id');
            $table->unsignedBigInteger('office_id');
            $table->foreign('office_id')->references('emp_office_id')->on('tbl_office');
            $table->unsignedBigInteger('desig_id');
            $table->foreign('desig_id')->references('desig_id')->on('tbl_desig_master');
            $table->string('emp_name')->nullable();
            $table->string('emp_doj')->nullable();
            $table->string('emp_gender')->nullable();
            $table->string('emp_aadhar_number')->nullable();
            $table->string('emp_pan_number')->nullable();
            $table->string('emp_father_name')->nullable();
            $table->string('emp_dob')->nullable();
            $table->string('emp_add_line_one')->nullable();
            $table->string('emp_add_line_two')->nullable();
            $table->string('emp_contact_number')->nullable();
            $table->string('emp_blood_group')->nullable();
            $table->string('emp_mail_id')->nullable();
            $table->string('emp_passbook_image')->nullable();
            $table->string('emp_bank_acc_number')->nullable();
            $table->string('emp_bank_ifsc_code')->nullable();
            $table->string('emp_bank_branch_name')->nullable();
            $table->string('is_sbi_account')->nullable();
            $table->string('emp_ref_name')->nullable();
            $table->string('emp_ref_number')->nullable();
            $table->string('emp_father_occupation')->nullable();
            $table->string('emp_father_number')->nullable();
            $table->string('emp_marital_status')->nullable();
            $table->string('emp_mother_name')->nullable();
            $table->string('emp_mother_occupation')->nullable();
            $table->string('emp_mother_number')->nullable();
            $table->string('emp_emerg_name')->nullable();
            $table->string('emp_emerg_number')->nullable();
            $table->string('emp_emerg_rship')->nullable();
            $table->string('emp_emerg_email')->nullable();
            $table->string('emp_tenth_regular')->nullable();
            $table->string('emp_tenth_inst')->nullable();
            $table->string('emp_tenth_year')->nullable();
            $table->string('emp_tenth_percent')->nullable();
            $table->string('emp_twelth_regular')->nullable();
            $table->string('emp_twelth_inst')->nullable();
            $table->string('emp_twelth_year')->nullable();
            $table->string('emp_twelth_percent')->nullable();
            $table->string('emp_degree_regular')->nullable();
            $table->string('emp_degree_inst')->nullable();
            $table->string('emp_degree_year')->nullable();
            $table->string('emp_degree_percent')->nullable();
            $table->string('emp_addnl_qual')->nullable();
            $table->string('emp_exp_org_name')->nullable();
            $table->string('emp_exp_org_exp')->nullable();
            $table->string('emp_exp_desg')->nullable();
            $table->string('emp_exp_years')->nullable();
            $table->string('emp_prof_ref_name')->nullable();
            $table->string('emp_prof_ref_number')->nullable();
            $table->string('emp_prof_ref_occup')->nullable();
            $table->string('emp_uan_no')->nullable();
            $table->string('emp_esic_no')->nullable();
            $table->string('emp_shrt_sz')->nullable();
            $table->string('emp_trou_sz')->nullable();
            $table->string('emp_shoe_sz')->nullable();
            $table->string('emp_first_emp_status')->nullable();
            $table->string('emp_prev_org_name')->nullable();
            $table->string('emp_years_exp')->nullable();
            $table->string('emp_last_drwn_salary')->nullable();
            $table->string('emp_date_cesation')->nullable();
            $table->string('emp_is_meter_reader')->nullable();
            $table->string('emp_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_employee_master');
    }
}
