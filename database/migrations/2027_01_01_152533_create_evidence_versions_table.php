
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidence_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evidence_id')
                ->constrained('evidences')
                ->restrictOnDelete();

            $table->unsignedInteger('version_number');
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size');
            $table->char('sha256', 64);

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['evidence_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence_versions');
    }
};
