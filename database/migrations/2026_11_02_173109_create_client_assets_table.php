<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Foto/video klien hasil sync dari link Google Drive.
     */
    public function up(): void
    {
        Schema::create('client_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_drive_source_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('drive_file_id');
            $table->string('file_type')->index();
            $table->string('alt')->nullable();
            $table->integer('sort_order')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'drive_file_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_assets');
    }
};
