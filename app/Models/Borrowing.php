<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = ['book_id', 'member_id', 'user_id', 'quantity', 'borrower_name', 'borrower_email', 'borrower_phone', 'borrowed_at', 'due_at', 'returned_at'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'borrowed_at' => 'date', 'due_at' => 'date', 'returned_at' => 'date'];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dueDateExtensions()
    {
        return $this->hasMany(DueDateExtension::class)->oldest();
    }

    public function isOverdue(): bool
    {
        return is_null($this->returned_at) && $this->due_at->isPast();
    }
}
