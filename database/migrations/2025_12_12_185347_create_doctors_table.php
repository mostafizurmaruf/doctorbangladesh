<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('bm_dc_number')->nullable();
            $table->text('degree')->nullable();
            $table->text('training')->nullable();
            $table->text('workplace')->nullable();
            $table->string('designation')->nullable();
            $table->string('trxid')->nullable();
            $table->text('feedback')->nullable();
            $table->text('image')->nullable();
            $table->enum('status',['0','1'])->default('0')->comment('0=deactive,1=active')->nullable();
            $table->text('about_us')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
