<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء الأدوار
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'callcenter']);
        Role::firstOrCreate(['name' => 'HR']);

        // قائمة الصلاحيات المبنية على أسماء API
        $permissions = [
            // Pages
            'pages.index', 'pages.show', 'pages.store', 'pages.update', 'pages.destroy',

            // Sections
            'sections.index', 'sections.show', 'sections.store', 'sections.update', 'sections.destroy', 'sections.getByPage',

            // SubSections
            'subsections.index', 'subsections.show', 'subsections.store', 'subsections.update', 'subsections.destroy', 'subsections.getBySection', 'subsections.getByPage',

            // Contents
            'contents.index', 'contents.show', 'contents.store', 'contents.update', 'contents.destroy', 'contents.getByType',

            // Customer Reviews
            'customer_reviews.index', 'customer_reviews.show', 'customer_reviews.store', 'customer_reviews.update', 'customer_reviews.destroy', 'customer_reviews.getByType',

            // Offers
            'offers.index', 'offers.show', 'offers.store', 'offers.update', 'offers.destroy',

            // Media Offers
            'media_offers.index', 'media_offers.update', 'media_offers.destroy',

            // Media Pages
            'media_pages.index', 'media_pages.store', 'media_pages.update', 'media_pages.destroy',

            // Media Contents
            'media_contents.index', 'media_contents.show', 'media_contents.store', 'media_contents.update', 'media_contents.destroy', 'media_contents.storeWithMedia', 'media_contents.storeWithMultipleHRFiles',

            // Services
            'services.index', 'services.show', 'services.store', 'services.update', 'services.destroy',

            // Complaints
            'complaints.index', 'complaints.store', 'complaints.my', 'complaints.updateStatus',

            // Public Complaints
            'public_complaints.index', 'public_complaints.store', 'public_complaints.updateStatus',

            // Users
            'users.index',

            // Polls
            'polls.index', 'polls.show', 'polls.store', 'polls.update', 'polls.destroy', 'polls.getActive', 'polls.results',

            // Profile
            'profile.view', 'profile.updatePassword',

            // Employees
            'employees.index', 'employees.show', 'employees.store', 'employees.update', 'employees.delete',

            // Job Announcements
            'job_announcements.index', 'job_announcements.show', 'job_announcements.store', 'job_announcements.update', 'job_announcements.destroy', 'job_announcements.updateStatus', 'job_announcements.storeWithMedia',

            // Media Files
            'media_files.index', 'media_files.show', 'media_files.store', 'media_files.update', 'media_files.destroy',

            // Job Applications
            'job_applications.index', 'job_applications.show', 'job_applications.store', 'job_applications.update', 'job_applications.destroy',

            // Procurements
            'procurements.index', 'procurements.show', 'procurements.store', 'procurements.update', 'procurements.destroy',
        ];

        // إنشاء الصلاحيات
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // منح كافة الصلاحيات للأدمن
        $adminRole->syncPermissions(Permission::all());
    }
}
