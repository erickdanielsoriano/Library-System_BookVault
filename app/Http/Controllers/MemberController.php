<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->search, fn ($query, $search) => $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('member_id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create', [
            'member' => new Member,
            'memberIdPreview' => Member::nextMemberId(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['joined_date'] = today();
        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('member-avatars', 'public')
            : null;

        try {
            DB::transaction(function () use ($data, $avatarPath): void {
                $sequence = DB::table('member_id_sequences')->lockForUpdate()->firstOrFail();
                $nextNumber = $sequence->last_number + 1;

                DB::table('member_id_sequences')->where('id', $sequence->id)->update([
                    'last_number' => $nextNumber,
                    'updated_at' => now(),
                ]);

                $member = new Member($data);
                $member->member_id = 'MEM-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
                $member->avatar_path = $avatarPath;
                $member->save();
            });
        } catch (Throwable $exception) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }

            throw $exception;
        }

        return redirect()->route('members.index')->with('success', 'Member added successfully.');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $this->validatedData($request);
        $oldAvatarPath = $member->avatar_path;
        $newAvatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('member-avatars', 'public')
            : null;

        if ($newAvatarPath) {
            $data['avatar_path'] = $newAvatarPath;
        } elseif ($request->boolean('remove_avatar')) {
            $data['avatar_path'] = null;
        }

        try {
            $member->update($data);
        } catch (Throwable $exception) {
            if ($newAvatarPath) {
                Storage::disk('public')->delete($newAvatarPath);
            }

            throw $exception;
        }

        if ($oldAvatarPath && ($newAvatarPath || $request->boolean('remove_avatar'))) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()->route('members.show', $member)->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $avatarPath = $member->avatar_path;
        $member->delete();

        if ($avatarPath) {
            Storage::disk('public')->delete($avatarPath);
        }

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }

    private function validatedData(Request $request, bool $includeStatus = true): array
    {
        $rules = [
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'remove_avatar' => 'nullable|boolean',
        ];

        if ($includeStatus) {
            $rules['status'] = 'required|in:active,inactive';
        }

        return $request->validate($rules);
    }
}
