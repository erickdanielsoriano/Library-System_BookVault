<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'inventory');
        $from = $request->input('from');
        $to = $request->input('to');
        $borrowings = Borrowing::with('book')->when($from, fn ($q) => $q->whereDate('borrowed_at', '>=', $from))->when($to, fn ($q) => $q->whereDate('borrowed_at', '<=', $to))->when($type === 'returned', fn ($q) => $q->whereNotNull('returned_at'))->when($type === 'overdue', fn ($q) => $q->whereNull('returned_at')->whereDate('due_at', '<', today()))->latest()->get();

        return view('reports.index', compact('type', 'from', 'to', 'borrowings'));
    }
}
