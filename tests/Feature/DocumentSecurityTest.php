<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DocumentSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create([
            'name' => 'GCPS',
            'code' => 'GCPS-01',
            'email' => 'contact@gcps.com',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'status' => 'active',
        ]);
    }

    private function createUserWithRole(string $roleName, array $permissions = []): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['display_name' => $roleName, 'description' => $roleName]
        );

        $permIds = [];
        foreach ($permissions as $permName) {
            $perm = Permission::firstOrCreate(
                ['name' => $permName],
                ['module' => explode('.', $permName)[0], 'description' => $permName]
            );
            $permIds[] = $perm->id;
        }
        $role->permissions()->sync($permIds);

        return User::create([
            'company_id' => $this->company->id,
            'name' => $roleName . ' User',
            'email' => strtolower(str_replace(' ', '', $roleName)) . uniqid() . '@gcpserp.com',
            'password' => Hash::make('password'),
            'role' => $roleName,
            'is_active' => true,
        ]);
    }

    public function test_unauthenticated_document_download_returns_401(): void
    {
        $this->getJson('/api/v1/documents/1/download')->assertStatus(401);
    }

    public function test_unauthorized_user_cannot_download_another_users_document(): void
    {
        $owner = $this->createUserWithRole('Field Sales', ['documents.view']);
        $other = $this->createUserWithRole('Field Sales', ['documents.view']);

        $doc = Document::create([
            'company_id' => $this->company->id,
            'name' => 'Customer KYC',
            'original_name' => 'kyc.pdf',
            'file_path' => 'documents/kyc.pdf',
            'created_by' => $owner->id,
            'status' => 'pending',
        ]);

        $this->actingAs($other, 'sanctum')
            ->getJson("/api/v1/documents/{$doc->id}/download")
            ->assertStatus(403);
    }
}
