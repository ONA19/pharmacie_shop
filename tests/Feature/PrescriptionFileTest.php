<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PrescriptionFileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_submitted_file_is_stored_privately(): void
    {
        $prescription = $this->submitPrescription();

        Storage::disk('local')->assertExists($prescription->file_path);
        Storage::disk('public')->assertMissing($prescription->file_path);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('medi-express.prescriptions.file', $this->submitPrescription()))
            ->assertRedirect(route('login'));
    }

    #[TestWith([UserRole::Customer])]
    #[TestWith([UserRole::Courier])]
    public function test_non_pharmacy_role_is_forbidden(UserRole $role): void
    {
        $this->actingAs($this->userWithRole($role))
            ->get(route('medi-express.prescriptions.file', $this->submitPrescription()))
            ->assertForbidden();
    }

    #[TestWith([UserRole::Pharmacist])]
    #[TestWith([UserRole::Admin])]
    public function test_pharmacy_staff_can_open_file_from_dashboard(UserRole $role): void
    {
        $prescription = $this->submitPrescription();
        $url = route('medi-express.prescriptions.file', $prescription);

        $this->actingAs($this->userWithRole($role));
        $this->get(route('medi-express.admin'))->assertOk()->assertSee($url);

        $response = $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame(Storage::disk('local')->get($prescription->file_path), $response->streamedContent());
    }

    public function test_missing_file_returns_404(): void
    {
        $prescription = $this->submitPrescription();
        Storage::disk('local')->delete($prescription->file_path);

        $this->actingAs($this->userWithRole(UserRole::Pharmacist))
            ->get(route('medi-express.prescriptions.file', $prescription))
            ->assertNotFound();
    }

    public function test_replacing_file_keeps_it_private_and_deletes_the_old_one(): void
    {
        $prescription = $this->submitPrescription();
        $oldPath = $prescription->file_path;

        $this->actingAs($this->userWithRole(UserRole::Pharmacist))
            ->patch(route('medi-express.prescriptions.update', $prescription), [
                'doctor_name' => 'Dr. Mba',
                'prescribed_at' => now()->toDateString(),
                'medications_text' => '',
                'status' => 'approved',
                'prescription_file' => UploadedFile::fake()->create('nouvelle.pdf', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('medi-express.admin'));

        $newPath = $prescription->fresh()->file_path;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('local')->assertExists($newPath)->assertMissing($oldPath);
        Storage::disk('public')->assertMissing($newPath);
    }

    private function submitPrescription(): Prescription
    {
        $file = UploadedFile::fake()->create('ordonnance.pdf', 10, 'application/pdf');
        $path = 'prescriptions/'.$file->hashName();
        Storage::disk('local')->put($path, $file->getContent());

        return Prescription::query()->create([
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'status' => 'pending',
        ]);
    }

    private function userWithRole(UserRole $role): User
    {
        return User::factory()->create(['role' => $role]);
    }
}
