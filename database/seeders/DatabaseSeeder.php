<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles & Permissions
        $rolesList = [
            'Super Admin' => 'Unrestricted full access to all enterprise modules and system configurations',
            'Admin' => 'Enterprise administrator with system settings and user management privileges',
            'HR Manager' => 'Access to workforce, attendance, recruitment, and payroll management',
            'Inventory Manager' => 'Access to stock, warehouses, suppliers, and inventory movements',
            'CRM Manager' => 'Access to leads, pipelines, customer accounts, and client opportunities',
            'Sales Manager' => 'Access to quotations, sales orders, invoices, and revenue tracking',
            'Finance Manager' => 'Access to ledger, accounting, transactions, and financial analysis',
            'Procurement Manager' => 'Access to purchase orders, supplier payments, and goods receipts',
            'Project Manager' => 'Access to projects, tasks, sprint planning, and timesheet approvals',
            'Support Manager' => 'Access to ticket helpdesk, customer escalations, and SLA monitoring',
            'Employee' => 'Standard self-service employee portal access',
        ];

        $createdRoles = [];
        foreach ($rolesList as $rName => $rDesc) {
            $createdRoles[$rName] = Role::create([
                'name' => $rName,
                'display_name' => $rName,
                'description' => $rDesc,
            ]);
        }

        $modules = ['dashboard', 'hrm', 'inventory', 'crm', 'pos', 'assets', 'documents', 'finance', 'sales', 'procurement', 'projects', 'support', 'users', 'settings'];
        $actions = ['view', 'create', 'edit', 'delete', 'export'];

        $allPermIds = [];
        foreach ($modules as $mod) {
            foreach ($actions as $act) {
                $perm = Permission::create([
                    'name' => "{$mod}.{$act}",
                    'module' => ucfirst($mod),
                    'description' => "Permission to {$act} {$mod}",
                ]);
                $allPermIds[] = $perm->id;
            }
        }
        $createdRoles['Super Admin']->permissions()->sync($allPermIds);
        $createdRoles['Admin']->permissions()->sync($allPermIds);

        // Default Company & Super Admin Login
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

        $roleUsers = [
            ['role' => 'Super Admin', 'name' => 'Super Admin', 'email' => 'admin@gcpserp.com'],
            ['role' => 'Field Sales', 'name' => 'Field Sales', 'email' => 'fieldsales@gcpserp.com'],
            ['role' => 'HR Manager', 'name' => 'HR Manager', 'email' => 'hr@gcpserp.com'],
            ['role' => 'Purchase Manager', 'name' => 'Purchase Manager', 'email' => 'purchase@gcpserp.com'],
            ['role' => 'Service Engineer', 'name' => 'Service Engineer', 'email' => 'service@gcpserp.com'],
            ['role' => 'Store Executive', 'name' => 'Store Executive', 'email' => 'store@gcpserp.com'],
            ['role' => 'Licensing Manager', 'name' => 'Licensing Manager', 'email' => 'licensing@gcpserp.com'],
            ['role' => 'Tally Sales', 'name' => 'Tally Sales', 'email' => 'tallysales@gcpserp.com'],
            ['role' => 'Sales Manager', 'name' => 'Sales Manager', 'email' => 'sales@gcpserp.com'],
            ['role' => 'Quantity Surveyor', 'name' => 'Quantity Surveyor', 'email' => 'qs@gcpserp.com'],
            ['role' => 'Counter Engineer', 'name' => 'Counter Engineer', 'email' => 'counter@gcpserp.com'],
            ['role' => 'Project Engineer', 'name' => 'Project Engineer', 'email' => 'projecteng@gcpserp.com'],
            ['role' => 'Project Manager', 'name' => 'Project Manager', 'email' => 'projectmgr@gcpserp.com'],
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

        $this->call(CanonicalRolesSeeder::class);
    }
}
