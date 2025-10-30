<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('employers')->onDelete('cascade');
            $table->string('uan');
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('gross_salary');
            $table->integer('epf_amt');
            $table->integer('eps_amt');
            $table->integer('edli_amt');
            $table->integer('ee_amt');
            $table->integer('calculate_eps_amt');
            $table->integer('er_amt');
            $table->integer('ncr_days');
            $table->integer('refunds')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
