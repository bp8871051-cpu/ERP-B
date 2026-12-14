<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Canonical 14 Roles
        $rolesList = [
            'Super Admin' => 'Unrestricted full access to all enterprise modules and system configurations',
            'Telecaller' => 'Access to lead calling, follow-ups, and CRM call logs',
            'Field Sales' => 'Access to field visits, client meetings, and lead/deal updates',
            'Sales Manager' => 'Access to quotations, sales orders, invoices, and revenue tracking',
            'Project Manager' => 'Access to projects, tasks, sprint planning, and timesheet approvals',
            'Project Engineer' => 'Access to project execution, engineering tasks, and site updates',
            'Quality Engineer' => 'Access to quality control inspections, NCRs, and defect triage',
            'Service Engineer' => 'Access to service tickets, field maintenance, and customer support',
            'Store Executive' => 'Access to stock, warehouses, goods receipts, and inventory movements',
            'Licensing Manager' => 'Access to software licenses, renewals, and seat allocations',
            'Account Executive' => 'Access to ledger, accounting, expenses, and financial transactions',
            'HR Manager' => 'Access to workforce, attendance, recruitment, and payroll management',
            'Document Verifier' => 'Access to document verification, compliance records, and approvals',
            'Purchase Manager' => 'Access to purchase orders, suppliers, and procurement workflows',
        ];

        $createdRoles = [];
        foreach ($rolesList as $rName => $rDesc) {
            $createdRoles[$rName] = Role::firstOrCreate(
                ['name' => $rName],
                [
                    'display_name' => $rName,
                    'description' => $rDesc,
                ]
            );
        }

        // Remove any roles not in the 14-role list
        Role::whereNotIn('name', array_keys($rolesList))->delete();

        // 2. Permissions
        $modules = ['dashboard', 'hrm', 'inventory', 'crm', 'pos', 'assets', 'documents', 'finance', 'sales', 'procurement', 'projects', 'support', 'users', 'settings'];
        $actions = ['view', 'create', 'edit', 'delete', 'export'];

        $allPermIds = [];
        foreach ($modules as $mod) {
            foreach ($actions as $act) {
                $perm = Permission::firstOrCreate(
                    ['name' => "{$mod}.{$act}"],
                    [
                        'module' => ucfirst($mod),
                        'description' => "Permission to {$act} {$mod}",
                    ]
                );
                $allPermIds[] = $perm->id;
            }
        }
        $createdRoles['Super Admin']->permissions()->sync($allPermIds);

        $telecallerPermIds = Permission::whereIn('name', [
            'dashboard.view',
            'crm.view', 'crm.create', 'crm.edit',
            'sales.view', 'sales.create',
            'finance.view', 'finance.create',
            'hrm.view', 'hrm.create',
            'settings.view', 'users.view',
        ])->pluck('id')->toArray();
        $createdRoles['Telecaller']->permissions()->sync($telecallerPermIds);

        $qualityPermIds = Permission::whereIn('name', [
            'dashboard.view',
            'crm.view', 'crm.create',
            'inventory.view',
            'projects.view',
            'finance.view', 'finance.create',
            'hrm.view', 'hrm.create',
        ])->pluck('id')->toArray();
        $createdRoles['Quality Engineer']->permissions()->sync($qualityPermIds);

        $fieldSalesPermIds = Permission::whereIn('name', [
            'dashboard.view',
            'crm.view', 'crm.create', 'crm.edit',
            'sales.view', 'sales.create',
            'sales.view', 'sales.create',
            'documents.view', 'documents.create',
            'finance.view', 'finance.create',
            'hrm.view', 'hrm.create',
        ])->pluck('id')->toArray();
        $createdRoles['Field Sales']->permissions()->sync($fieldSalesPermIds);

        // Ensure every other role can at least view dashboard and view/create Leads
        $baseLeadPerms = Permission::whereIn('name', ['dashboard.view', 'crm.view', 'crm.create'])->pluck('id')->toArray();
        foreach ($createdRoles as $rName => $roleModel) {
            if (!in_array($rName, ['Super Admin', 'Telecaller', 'Quality Engineer', 'Field Sales'], true)) {
                $roleModel->permissions()->syncWithoutDetaching($baseLeadPerms);
            }
        }

        // 3. Default Company & 14 Role Login Accounts
        $company = Company::firstOrCreate(
            ['code' => 'GCPS-01'],
            [
                'name' => 'GCPS',
                'email' => 'contact@gcps.com',
                'phone' => '+91 98250 00001',
                'address' => 'India',
                'currency' => 'INR',
                'currency_symbol' => '₹',
                'status' => 'active',
            ]
        );

        Warehouse::firstOrCreate(
            ['code' => 'WH-001'],
            [
                'company_id' => $company->id,
                'name' => 'Main Warehouse',
                'status' => 'active',
            ]
        );

        $roleUsers = [
            ['role' => 'Super Admin', 'name' => 'Super Admin', 'email' => 'admin@gcpserp.com'],
            ['role' => 'Telecaller', 'name' => 'Telecaller', 'email' => 'telecaller@gcpserp.com'],
            ['role' => 'Field Sales', 'name' => 'Field Sales', 'email' => 'fieldsales@gcpserp.com'],
            ['role' => 'Sales Manager', 'name' => 'Sales Manager', 'email' => 'sales@gcpserp.com'],
            ['role' => 'Project Manager', 'name' => 'Project Manager', 'email' => 'projectmgr@gcpserp.com'],
            ['role' => 'Project Engineer', 'name' => 'Project Engineer', 'email' => 'projecteng@gcpserp.com'],
            ['role' => 'Quality Engineer', 'name' => 'Quality Engineer', 'email' => 'quality@gcpserp.com'],
            ['role' => 'Service Engineer', 'name' => 'Service Engineer', 'email' => 'service@gcpserp.com'],
            ['role' => 'Store Executive', 'name' => 'Store Executive', 'email' => 'store@gcpserp.com'],
            ['role' => 'Licensing Manager', 'name' => 'Licensing Manager', 'email' => 'licensing@gcpserp.com'],
            ['role' => 'Account Executive', 'name' => 'Account Executive', 'email' => 'accounts@gcpserp.com'],
            ['role' => 'HR Manager', 'name' => 'HR Manager', 'email' => 'hr@gcpserp.com'],
            ['role' => 'Document Verifier', 'name' => 'Document Verifier', 'email' => 'documents@gcpserp.com'],
            ['role' => 'Purchase Manager', 'name' => 'Purchase Manager', 'email' => 'purchase@gcpserp.com'],
        ];

        $defaultPassword = Hash::make('password');
        foreach ($roleUsers as $idx => $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'company_id' => $company->id,
                    'name' => $u['name'],
                    'password' => $defaultPassword,
                    'role' => $u['role'],
                    'phone' => '+91 98250 ' . str_pad((string) ($idx + 1), 5, '0', STR_PAD_LEFT),
                    'is_active' => true,
                ]
            );
        }
    }
}
