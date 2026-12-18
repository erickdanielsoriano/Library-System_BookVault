<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberAndBorrowingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_ids_are_generated_sequentially_and_avatar_is_stored(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $memberData = [
            'full_name' => 'First Member',
            'email' => 'first@example.com',
            'phone' => '09170000001',
            'address' => 'First address',
            'status' => 'active',
            'avatar' => UploadedFile::fake()->create('first.png', 100, 'image/png'),
        ];

        $this->actingAs($user)->get(route('members.create'))->assertSee('MEM-001');
        $this->actingAs($user)->post(route('members.store'), $memberData)->assertRedirect(route('members.index'));
        $firstMember = Member::query()->firstOrFail();

        $this->assertSame('MEM-001', $firstMember->member_id);
        $this->assertNotNull($firstMember->avatar_path);
        Storage::disk('public')->assertExists($firstMember->avatar_path);

        $this->actingAs($user)->delete(route('members.destroy', $firstMember));
        $this->actingAs($user)->post(route('members.store'), [
            ...$memberData,
            'email' => 'second@example.com',
            'avatar' => UploadedFile::fake()->create('second.png', 100, 'image/png'),
        ]);

        $this->assertSame('MEM-002', Member::query()->latest('id')->firstOrFail()->member_id);
    }

    public function test_issue_and_return_update_stock_by_the_requested_quantity(): void
    {
        $user = User::factory()->create();
        $member = Member::factory()->create();
        $member->forceFill(['member_id' => 'MEM-001'])->save();
        $book = Book::factory()->create(['total_copies' => 10, 'available_copies' => 10]);

        $this->actingAs($user)->post(route('borrowings.store'), [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'quantity' => 3,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(14)->toDateString(),
        ])->assertRedirect(route('borrowings.index'));

        $book->refresh();
        $borrowing = Borrowing::query()->firstOrFail();
        $this->assertSame(3, $borrowing->quantity);
        $this->assertSame(7, $book->available_copies);

        $this->actingAs($user)->post(route('borrowings.return', $borrowing))->assertRedirect();
        $this->assertSame(10, $book->refresh()->available_copies);
    }

    public function test_member_avatar_can_be_replaced_and_removed(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $member = Member::factory()->create(['avatar_path' => 'member-avatars/old.png']);
        $member->forceFill(['member_id' => 'MEM-001'])->save();
        Storage::disk('public')->put('member-avatars/old.png', 'old avatar');

        $this->actingAs($user)->put(route('members.update', $member), [
            'full_name' => $member->full_name,
            'email' => $member->email,
            'phone' => $member->phone,
            'address' => $member->address,
            'status' => 'active',
            'avatar' => UploadedFile::fake()->create('new.png', 100, 'image/png'),
        ]);

        $member->refresh();
        $this->assertNotSame('member-avatars/old.png', $member->avatar_path);
        Storage::disk('public')->assertMissing('member-avatars/old.png');
        Storage::disk('public')->assertExists($member->avatar_path);

        $this->actingAs($user)->put(route('members.update', $member), [
            'full_name' => $member->full_name,
            'email' => $member->email,
            'phone' => $member->phone,
            'address' => $member->address,
            'status' => 'active',
            'remove_avatar' => '1',
        ]);

        $this->assertNull($member->refresh()->avatar_path);
    }

    public function test_issue_rejects_quantity_above_available_stock(): void
    {
        $user = User::factory()->create();
        $member = Member::factory()->create();
        $member->forceFill(['member_id' => 'MEM-001'])->save();
        $book = Book::factory()->create(['total_copies' => 2, 'available_copies' => 2]);

        $response = $this->actingAs($user)->from(route('borrowings.create'))->post(route('borrowings.store'), [
            'member_id' => $member->id,
            'book_id' => $book->id,
            'quantity' => 3,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(14)->toDateString(),
        ]);

        $response->assertRedirect(route('borrowings.create'));
        $response->assertSessionHasErrors('quantity');
        $this->assertSame(2, $book->refresh()->available_copies);
        $this->assertDatabaseCount('borrowings', 0);
    }
}
