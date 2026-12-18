<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Member extends Model
{
    use HasFactory;

    protected $fillable = ['full_name', 'email', 'phone', 'address', 'joined_date', 'status', 'avatar_path'];

    protected function casts(): array
    {
        return ['joined_date' => 'date'];
    }

    public static function nextMemberId(): string
    {
        $lastNumber = (int) (DB::table('member_id_sequences')->value('last_number') ?? 0);

        return 'MEM-'.str_pad((string) ($lastNumber + 1), 3, '0', STR_PAD_LEFT);
    }
}
