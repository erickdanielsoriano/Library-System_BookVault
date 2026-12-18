<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->string('borrower_phone', 50)->nullable()->after('borrower_email');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->dropColumn('borrower_phone');
        });
    }
};
