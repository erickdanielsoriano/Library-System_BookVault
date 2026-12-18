<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DueDateExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'original_due_date',
        'previous_due_date',
        'new_due_date',
        'extended_by',
        'extended_at',
    ];

    protected function casts(): array
    {
        return [
            'original_due_date' => 'date',
            'previous_due_date' => 'date',
            'new_due_date' => 'date',
            'extended_at' => 'datetime',
        ];
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'extended_by');
    }
}
