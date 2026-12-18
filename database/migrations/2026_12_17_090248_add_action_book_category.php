<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')->insertOrIgnore([
            'name' => 'Action',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')
            ->where('name', 'Action')
            ->whereNotExists(function ($query): void {
                $query->select(DB::raw(1))
                    ->from('books')
                    ->whereColumn('books.category_id', 'categories.id');
            })
            ->delete();
    }
};
