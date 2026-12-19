<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PartnerProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    private function partner(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'partner',
            'name' => 'Partner Lama',
        ], $attributes));
    }

    private function profilePayload(array $overrides = []): array
    {
        return array_merge([
            '_method' => 'PUT',
            'name' => 'Partner Baru',
            'business_name' => 'Toko Anggrek Baru',
            'whatsapp_number' => '081234567890',
        ], $overrides);
    }

    public function test_avatar_upload_uses_random_safe_filename_instead_of_client_name(): void
    {
        Storage::fake('avatars');

        $partner = $this->partner();
        $file = UploadedFile::fake()->image('../../Avatar Saya (1).JPG', 120, 120);

        $response = $this->actingAs($partner)
            ->from(route('partner.profile'))
            ->post(route('partner.profile.update'), $this->profilePayload([
                'avatar' => $file,
            ]));

        $response->assertRedirect(route('partner.profile'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Profil berhasil diperbarui!');

        $partner->refresh();
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{40}\.(jpg|jpeg|png|gif)$/', $partner->avatar);
        $this->assertStringNotContainsString('Avatar', $partner->avatar);
        $this->assertStringNotContainsString('Saya', $partner->avatar);
        $this->assertStringNotContainsString('..', $partner->avatar);

        Storage::disk('avatars')->assertExists($partner->avatar);

        $this->assertDatabaseHas('users', [
            'id' => $partner->id,
            'name' => 'Partner Baru',
            'avatar' => $partner->avatar,
        ]);
        $this->assertDatabaseHas('partner', [
            'email' => $partner->email,
            'nama_partner' => 'Toko Anggrek Baru',
            'no_telepon' => '081234567890',
        ]);
    }

    public function test_uploading_new_avatar_deletes_only_old_avatar_file(): void
    {
        Storage::fake('avatars');

        Storage::disk('avatars')->put('old-avatar.jpg', 'old-avatar-content');
        $partner = $this->partner(['avatar' => 'old-avatar.jpg']);

        $response = $this->actingAs($partner)
            ->from(route('partner.profile'))
            ->post(route('partner.profile.update'), $this->profilePayload([
                'avatar' => UploadedFile::fake()->image('new-photo.png', 100, 100),
            ]));

        $response->assertRedirect(route('partner.profile'))
            ->assertSessionHasNoErrors();

        $newAvatar = $partner->fresh()->avatar;
        $this->assertNotSame('old-avatar.jpg', $newAvatar);
        Storage::disk('avatars')->assertMissing('old-avatar.jpg');
        Storage::disk('avatars')->assertExists($newAvatar);
    }

    public function test_non_image_or_oversized_avatar_is_rejected_without_changing_profile(): void
    {
        Storage::fake('avatars');

        $partner = $this->partner(['avatar' => 'existing.jpg']);
        Storage::disk('avatars')->put('existing.jpg', 'existing-avatar');

        $tmpFile = tempnam(sys_get_temp_dir(), 'avatar-test-');
        file_put_contents($tmpFile, 'bukan file gambar');

        try {
            $this->actingAs($partner)
                ->from(route('partner.profile'))
                ->post(route('partner.profile.update'), $this->profilePayload([
                    'avatar' => new UploadedFile($tmpFile, 'avatar.jpg', 'image/jpeg', null, true),
                ]))
                ->assertRedirect(route('partner.profile'))
                ->assertSessionHasErrors('avatar');
        } finally {
            @unlink($tmpFile);
        }

        $this->actingAs($partner)
            ->from(route('partner.profile'))
            ->post(route('partner.profile.update'), $this->profilePayload([
                'avatar' => UploadedFile::fake()->image('besar.jpg', 100, 100)->size(3000),
            ]))
            ->assertRedirect(route('partner.profile'))
            ->assertSessionHasErrors('avatar');

        $partner->refresh();
        $this->assertSame('Partner Lama', $partner->name);
        $this->assertSame('existing.jpg', $partner->avatar);
        Storage::disk('avatars')->assertExists('existing.jpg');
        $this->assertSame(['existing.jpg'], Storage::disk('avatars')->allFiles());
    }

    public function test_updating_profile_without_avatar_keeps_existing_avatar(): void
    {
        Storage::fake('avatars');

        Storage::disk('avatars')->put('keep-me.jpg', 'avatar-content');
        $partner = $this->partner(['avatar' => 'keep-me.jpg']);

        $this->actingAs($partner)
            ->from(route('partner.profile'))
            ->post(route('partner.profile.update'), $this->profilePayload())
            ->assertRedirect(route('partner.profile'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame('keep-me.jpg', $partner->fresh()->avatar);
        Storage::disk('avatars')->assertExists('keep-me.jpg');
    }
}
