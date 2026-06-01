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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->string('nis', 50)->unique(); 
            $table->string('nisn', 50)->nullable()->unique(); 
            $table->string('nama_lengkap', 255); 
            $table->string('tempat_lahir', 100)->nullable(); 
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable(); 
            $table->string('agama', 20)->nullable(); 
            $table->text('alamat')->nullable(); 
            $table->string('no_telp', 20)->nullable(); 
            $table->string('nama_ayah', 255)->nullable(); 
            $table->string('nama_ibu', 255)->nullable(); 
            $table->string('pekerjaan_ortu', 100)->nullable(); 
            $table->timestamps();
            $table->softDeletes(); 
            
            $table->index('nis'); 
            $table->index('nisn'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
