<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('image'); // path gambar
            $table->string('title'); // judul projek
            $table->text('description'); // deskripsi projek
            $table->string('figma_link')->nullable(); // link figma opsional
            $table->string('github_link')->nullable(); // link github opsional
            $table->string('web_link')->nullable(); // link hosting web opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
