<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile_and_persist_a_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Updated Reader',
            'email' => 'updated@example.com',
            'profile_photo' => new UploadedFile(base_path('public/images/bookvault-library-background.png'), 'profile.png', 'image/png', UPLOAD_ERR_OK, true),
        ]);

        $response->assertSessionHas('success', 'Profile updated successfully.');
        $user->refresh();
        $this->assertSame('Updated Reader', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_user_can_remove_their_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['avatar_path' => 'profile-photos/existing.png']);
        Storage::disk('public')->put($user->avatar_path, 'photo');

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'remove_photo' => '1',
        ]);

        $user->refresh();
        $this->assertNull($user->avatar_path);
        Storage::disk('public')->assertMissing('profile-photos/existing.png');
    }
}
