<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblOfficeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_office', function (Blueprint $table) {
            $table->bigIncrements('emp_office_id');
            $table->string('emp_office_name')->nullable();
            $table->string('emp_proj_name')->nullable();
            $table->text('emp_office_add')->nullable();
            $table->integer('emp_office_number')->nullable();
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
        Schema::dropIfExists('tbl_office');
    }
}
