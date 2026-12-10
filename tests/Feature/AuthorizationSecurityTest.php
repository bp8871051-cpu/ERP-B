<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthorizationSecurityTest extends TestCase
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

    public function test_unauthenticated_users_receive_401(): void
    {
        $this->getJson('/api/v1/hrm/leave')->assertStatus(401);
        $this->getJson('/api/v1/finance/expenses')->assertStatus(401);
        $this->getJson('/api/v1/finance/advances')->assertStatus(401);
    }

    public function test_telecaller_cannot_access_unauthorized_hr_or_finance_apis(): void
    {
        $telecaller = $this->createUserWithRole('Telecaller', ['crm.view']);

        $this->actingAs($telecaller, 'sanctum')
            ->getJson('/api/v1/hrm/leave')
            ->assertStatus(403);

        $this->actingAs($telecaller, 'sanctum')
            ->getJson('/api/v1/finance/expenses')
            ->assertStatus(403);

        $this->actingAs($telecaller, 'sanctum')
            ->getJson('/api/v1/finance/advances')
            ->assertStatus(403);
    }

    public function test_hr_manager_can_access_authorized_hr_records_only(): void
    {
        $hr = $this->createUserWithRole('HR Manager', ['hrm.view', 'hrm.create']);

        $this->actingAs($hr, 'sanctum')
            ->getJson('/api/v1/hrm/leave')
            ->assertStatus(200);

        $this->actingAs($hr, 'sanctum')
            ->getJson('/api/v1/finance/expenses')
            ->assertStatus(403);
    }

    public function test_account_executive_can_access_authorized_finance_records_only(): void
    {
        $accounts = $this->createUserWithRole('Account Executive', ['finance.view', 'finance.create']);

        $this->actingAs($accounts, 'sanctum')
            ->getJson('/api/v1/finance/expenses')
            ->assertStatus(200);

        $this->actingAs($accounts, 'sanctum')
            ->getJson('/api/v1/hrm/leave')
            ->assertStatus(403);
    }

    public function test_super_admin_retains_full_administrative_access(): void
    {
        $superAdmin = $this->createUserWithRole('Super Admin');

        $this->actingAs($superAdmin, 'sanctum')
            ->getJson('/api/v1/hrm/leave')
            ->assertStatus(200);

        $this->actingAs($superAdmin, 'sanctum')
            ->getJson('/api/v1/finance/expenses')
            ->assertStatus(200);
    }
}
