<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'dashboard.view',

            // Inventory
            'inventories.view',
            'inventories.create',
            'inventories.edit',
            'inventories.delete',

            // Homepage
            'hero-slides.manage',
            'featured-items.manage',
            'homepage-settings.manage',

            // Services
            'services.view',
            'services.manage',

            // Company
            'team.manage',
            'portfolio.manage',
            'testimonials.manage',

            // Blog
            'blogs.view',
            'blogs.create',
            'blogs.edit',
            'blogs.delete',
            'blog-categories.manage',
            'blog-tags.manage',
            'blog-comments.manage',

            // Website Pages
            'about.manage',
            'faqs.manage',
            'terms.manage',
            'privacy-policy.manage',

            // Messages
            'inquiries.view',
            'inquiries.manage',
            'contact-messages.view',
            'contact-messages.delete',
            'newsletter.view',
            'newsletter.delete',

            // Settings
            'settings.view',
            'settings.edit',

            // User & Role Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Roles তৈরি
        $superadmin = Role::firstOrCreate([
            'name' => 'superadmin',
            'guard_name' => 'web',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $staff = Role::firstOrCreate([
            'name' => 'staff',
            'guard_name' => 'web',
        ]);

        $customer = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        // Superadmin: সব Permission
        $superadmin->syncPermissions(Permission::all());

        // Admin: Dashboard, Website ও Business Management
        $admin->syncPermissions([
            'dashboard.view',
            'inventories.view',
            'inventories.create',
            'inventories.edit',
            'inventories.delete',
            'hero-slides.manage',
            'featured-items.manage',
            'homepage-settings.manage',
            'services.view',
            'services.manage',
            'team.manage',
            'portfolio.manage',
            'testimonials.manage',
            'blogs.view',
            'blogs.create',
            'blogs.edit',
            'blogs.delete',
            'blog-categories.manage',
            'blog-tags.manage',
            'blog-comments.manage',
            'about.manage',
            'faqs.manage',
            'terms.manage',
            'privacy-policy.manage',
            'inquiries.view',
            'inquiries.manage',
            'contact-messages.view',
            'contact-messages.delete',
            'newsletter.view',
            'newsletter.delete',
            'settings.view',
            'settings.edit',
            'users.view',
        ]);

        // Manager: Dashboard ও দৈনন্দিন Management
        $manager->syncPermissions([
            'dashboard.view',
            'inventories.view',
            'inventories.create',
            'inventories.edit',
            'services.view',
            'services.manage',
            'blogs.view',
            'blogs.create',
            'blogs.edit',
            'inquiries.view',
            'inquiries.manage',
            'contact-messages.view',
            'newsletter.view',
            'team.manage',
            'portfolio.manage',
            'testimonials.manage',
        ]);

        // Staff: সীমিত Access
        $staff->syncPermissions([
            'dashboard.view',
            'inventories.view',
            'inquiries.view',
            'contact-messages.view',
            'newsletter.view',
        ]);

        // Customer: Admin Dashboard Permission নেই
        $customer->syncPermissions([]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
