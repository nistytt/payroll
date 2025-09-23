<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPayrollProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_payroll_process', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('emp_id');
            $table->foreign('emp_id')->references('emp_id')->on('tbl_employee_master');
            $table->string('emp_paymonth')->nullable();
            $table->unsignedBigInteger('emp_sal_comp_id');
            $table->foreign('emp_sal_comp_id')->references('comp_id')->on('tbl_salary_comp');
            $table->string('emp_sal_value')->nullable();
            $table->string('salary_process_date')->nullable();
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
        Schema::dropIfExists('tbl_payroll_process');
    }
}
