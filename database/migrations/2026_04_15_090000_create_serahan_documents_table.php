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
        Schema::create('serahan_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained('permohonan')->onDelete('cascade');
            $table->unsignedTinyInteger('milestone');
            $table->string('document_key');
            $table->string('document_name');
            $table->string('template_filename')->nullable();
            $table->enum('required_uploader', ['participant', 'secretariat']);

            $table->string('uploaded_file_path')->nullable();
            $table->string('uploaded_original_name')->nullable();
            $table->string('uploaded_mime')->nullable();
            $table->unsignedBigInteger('uploaded_size')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('verification_status', ['menunggu', 'lulus', 'tolak'])->default('menunggu');
            $table->text('verification_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->unique(['permohonan_id', 'document_key']);
            $table->index(['permohonan_id', 'milestone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('serahan_documents');
    }
};
