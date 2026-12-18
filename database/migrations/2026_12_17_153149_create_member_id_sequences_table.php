<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('member_id_sequences', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        $lastNumber = 0;
        $members = DB::table('members')->orderBy('id')->get(['id']);

        foreach ($members as $index => $member) {
            $number = $index + 1;
            DB::table('members')->where('id', $member->id)->update([
                'member_id' => 'MEM-'.str_pad((string) $number, 3, '0', STR_PAD_LEFT),
            ]);
            $lastNumber = $number;
        }

        DB::table('member_id_sequences')->insert([
            'last_number' => $lastNumber,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_id_sequences');
    }
};
