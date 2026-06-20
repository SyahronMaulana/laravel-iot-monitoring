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
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('node_id')->constrained('nodes')->cascadeOnDelete();
            $table->decimal('suhu', 6, 2);
            $table->decimal('kelembapan', 6, 2);
            $table->unsignedInteger('asap');
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['node_id', 'created_at']);
            $table->index(['asap', 'created_at']);
            $table->index(['suhu', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
