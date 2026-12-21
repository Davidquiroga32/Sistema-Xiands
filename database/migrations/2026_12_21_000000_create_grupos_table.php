<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('nombre', 60)->unique();
            $table->string('color', 20);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::table('personas', function (Blueprint $table) {
            $table->foreignUlid('grupo_id')->nullable()->after('nombre_codeudor')->constrained('grupos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grupo_id');
        });

        Schema::dropIfExists('grupos');
    }
};
