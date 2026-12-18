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
        $categories = [
            'Fiction',
            'Fantasy',
            'Romance',
            'Mystery',
            'Horror',
            'Adventure',
            'Science Fiction',
            'Drama',
            'Biography',
            'History',
            'Religion',
            'Self-Help',
            'Health & Wellness',
            'Travel',
            'Cooking & Food',
            'Arts & Photography',
            'Business & Finance',
        ];

        foreach ($categories as $name) {
            DB::table('categories')->insertOrIgnore([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep seeded records during rollback to avoid removing categories assigned to books.
    }
};
