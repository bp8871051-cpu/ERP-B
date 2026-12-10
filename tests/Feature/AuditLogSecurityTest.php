<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditLogSecurityTest extends TestCase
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

    public function test_unauthorized_access_attempt_creates_audit_log(): void
    {
        $role = Role::create(['name' => 'Telecaller', 'display_name' => 'Telecaller', 'description' => 'Telecaller']);
        $perm = Permission::create(['name' => 'crm.view', 'module' => 'Crm', 'description' => 'crm.view']);
        $role->permissions()->sync([$perm->id]);

        $user = User::create([
            'company_id' => $this->company->id,
            'name' => 'Telecaller User',
            'email' => 'telecaller_audit@gcpserp.com',
            'password' => Hash::make('password'),
            'role' => 'Telecaller',
            'is_active' => true,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/hrm/leave')
            ->assertStatus(403);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'UNAUTHORIZED_ACCESS',
            'module' => 'Security',
        ]);
    }
}
