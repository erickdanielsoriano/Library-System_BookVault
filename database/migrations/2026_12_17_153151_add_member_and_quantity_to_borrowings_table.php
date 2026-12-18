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
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->foreignId('member_id')->nullable()->after('book_id')->constrained('members')->nullOnDelete();
            $table->unsignedInteger('quantity')->default(1)->after('member_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('member_id');
            $table->dropColumn('quantity');
        });
    }
};
