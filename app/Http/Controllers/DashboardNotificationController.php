<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardNotificationController extends Controller
{
    public function read(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(in_array($type, ['borrowed', 'returned', 'overdue', 'member'], true), 404);

        $key = $type.':'.$id;
        $read = $request->session()->get('dashboard_read_notifications', []);
        $read[$key] = true;
        $request->session()->put('dashboard_read_notifications', $read);

        if ($type === 'member') {
            return redirect()->route('members.show', $id);
        }

        $borrowing = Borrowing::findOrFail($id);

        return redirect()->route('borrowings.index', ['search' => $borrowing->borrower_name]);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $read = $request->session()->get('dashboard_read_notifications', []);

        foreach ($this->notificationKeys() as $key) {
            $read[$key] = true;
        }

        $request->session()->put('dashboard_read_notifications', $read);

        return back();
    }

    public function clearAll(Request $request): RedirectResponse
    {
        $cleared = $request->session()->get('dashboard_cleared_notifications', []);

        foreach ($this->notificationKeys() as $key) {
            $cleared[$key] = true;
        }

        $request->session()->put('dashboard_cleared_notifications', $cleared);

        return back();
    }

    /**
     * @return list<string>
     */
    private function notificationKeys(): array
    {
        $keys = [];

        foreach (Borrowing::query()->latest('borrowed_at')->limit(20)->get(['id', 'returned_at', 'due_at']) as $borrowing) {
            $type = $borrowing->returned_at ? 'returned' : ($borrowing->isOverdue() ? 'overdue' : 'borrowed');
            $keys[] = $type.':'.$borrowing->id;
        }

        foreach (Member::query()->latest()->limit(20)->pluck('id') as $id) {
            $keys[] = 'member:'.$id;
        }

        return $keys;
    }
}
