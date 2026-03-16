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
   Schema::create('stemflow_users', function (Blueprint $table) {
    $table->id();
    $table->string('username')->unique();
    $table->string('full_name')->nullable();
    $table->string('email')->unique();
    $table->string('password');
    $table->string('profile_pic')->nullable();
    $table->integer('otp_code')->nullable(); 
    $table->boolean('is_pro')->default(false);
    $table->timestamps();
});
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stemflow_users');
    }
};
