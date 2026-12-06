<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    private function needsGd(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('Ekstensi GD tidak tersedia.');
        }
    }

    public function test_initials_use_first_letters_of_up_to_two_words(): void
    {
        $this->assertSame('AP', User::factory()->make(['name' => 'arun prasetyo wibowo'])->initials());
        $this->assertSame('B', User::factory()->make(['name' => 'Budi'])->initials());
        $this->assertSame('É', User::factory()->make(['name' => 'élan'])->initials());
    }

    public function test_auto_avatar_color_is_stable_per_account_and_from_palette(): void
    {
        $a = User::factory()->make(['email' => 'a@example.com']);
        $this->assertSame($a->avatarColors(), $a->avatarColors());
        $this->assertContains($a->avatarColors(), User::AVATAR_PALETTE);

        $colors = collect(range(1, 40))
            ->map(fn ($i) => User::factory()->make(['email' => "user{$i}@example.com"])->avatarColors()[0])
            ->unique();
        $this->assertGreaterThan(3, $colors->count());
    }

    public function test_user_without_photo_gets_generated_initial_avatar_in_navbar(): void
    {
        $user = User::factory()->create(['role' => 'user', 'name' => 'Arun Prasetyo']);

        $this->actingAs($user)->get('/user/dashboard')
            ->assertOk()
            ->assertSee('Avatar Arun Prasetyo', false)
            ->assertSee('>AP</text>', false);
    }

    public function test_every_admin_shares_the_same_fixed_avatar(): void
    {
        $one = User::factory()->create(['role' => 'admin', 'name' => 'Admin Satu']);
        $two = User::factory()->create(['role' => 'admin', 'name' => 'Admin Dua']);

        $this->assertSame($one->avatarImageUrl(), $two->avatarImageUrl());
        $this->assertStringEndsWith('images/admin-avatar.svg', $one->avatarImageUrl());
        $this->assertFileExists(public_path('images/admin-avatar.svg'));

        $this->actingAs($one)->get('/admin/dashboard')->assertOk()->assertSee('images/admin-avatar.svg');
    }

    public function test_user_can_rename_account_without_uploading_photo(): void
    {
        $user = User::factory()->create(['role' => 'user', 'name' => 'Lama']);

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Foto profil');
        $this->actingAs($user)->patch('/profile', ['name' => 'Nama Baru'])->assertRedirect('/profile');

        $this->assertSame('Nama Baru', $user->fresh()->name);
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_profile_rejects_non_image_and_oversized_files(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Arun',
            'avatar' => UploadedFile::fake()->create('dokumen.pdf', 20, 'application/pdf'),
        ])->assertSessionHasErrors('avatar');

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Arun',
            'avatar' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_user_can_upload_replace_and_remove_photo(): void
    {
        $this->needsGd();
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'avatar' => UploadedFile::fake()->image('foto.jpg', 800, 500),
        ])->assertRedirect('/profile');

        $first = $user->fresh()->avatar;
        $this->assertStringStartsWith('avatars/', $first);
        Storage::disk('public')->assertExists($first);
        [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($first));
        $this->assertSame([256, 256], [$width, $height]);

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'avatar' => UploadedFile::fake()->image('baru.png', 300, 300),
        ]);
        $second = $user->fresh()->avatar;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($user)->delete('/profile/photo')->assertRedirect('/profile');
        $this->assertNull($user->fresh()->avatar);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_admin_and_guests_cannot_use_profile_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/profile')->assertRedirect('/login');
        $this->actingAs($admin)->get('/profile')->assertForbidden();
        $this->actingAs($admin)->patch('/profile', ['name' => 'X'])->assertForbidden();
    }
}
