<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('due_date_extensions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->cascadeOnDelete();
            $table->date('original_due_date');
            $table->date('previous_due_date');
            $table->date('new_due_date');
            $table->foreignId('extended_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('extended_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('due_date_extensions');
    }
};
