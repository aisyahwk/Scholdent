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
        Schema::create('registrants', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('scholarship_id')->nullable()->constrained()->onDelete('set null');
    $table->string('nik')->nullable();
    $table->string('birth_place')->nullable();
    $table->date('birth_date')->nullable();
    $table->integer('age')->nullable();
    $table->text('address')->nullable();
    $table->string('city')->nullable();
    $table->string('province')->nullable();
    $table->string('postal_code')->nullable();
    $table->string('school_origin')->nullable();
    $table->string('phone')->nullable();
    $table->string('document_ijazah')->nullable();
    $table->string('document_kk')->nullable();
    $table->enum('status', ['menunggu','diterima','ditolak'])->default('menunggu');
    $table->timestamps();
    $table->softDeletes(); // untuk fitur trash
});

    }

    /**
     * Reverse the migrations.
     */
     public function down(): void
    {
        Schema::dropIfExists('registrants');
    }
};
