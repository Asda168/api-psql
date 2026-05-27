<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->index()->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('gender')->nullable();
            $table->string('address')->nullable();
            $table->date('birthday')->nullable();
            $table->date('join_date')->nullable();
            $table->date('leave_date')->nullable();
            $table->foreignId('position_id')->nullable();
            $table->foreignId('branch_id')->nullable();
            $table->foreignId('manager_id')->nullable();
            $table->foreignId('media_id')->nullable();
            $table->boolean('is_active')->default(1);
            $table->string('token')->nullable();
            $table->dateTime('token_expire_at')->nullable();
            $table->addCreateUpdateDeleteBy();
            $table->softDeletes();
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
        Schema::dropIfExists('employees');
    }
}
