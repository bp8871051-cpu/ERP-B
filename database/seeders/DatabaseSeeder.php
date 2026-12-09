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

        User::firstOrCreate(
            ['email' => 'admin@gcpserp.com'],
            [
                'company_id' => $company->id,
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'Super Admin',
                'phone' => '+91 98250 00001',
                'is_active' => true,
            ]
        );

        $this->call(CanonicalRolesSeeder::class);
    }
}
