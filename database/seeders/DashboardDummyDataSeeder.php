<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DashboardDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $staffId = DB::table('users')->where('role', 'Staff')->orderBy('id')->value('id');
        $adminId = DB::table('users')->where('role', 'Admin')->orderBy('id')->value('id');

        if (! $staffId || ! $adminId) {
            throw new RuntimeException('Dashboard demo data requires at least one Staff and one Admin user.');
        }

        $firstMonth = CarbonImmutable::now()->startOfMonth()->subMonths(11);
        $activityTypes = ['Call', 'Meeting', 'Email'];
        $priorities = ['Low', 'Medium', 'High'];

        for ($offset = 0; $offset < 12; $offset++) {
            $date = $firstMonth->addMonths($offset)->addDays(9)->setTime(10, 0);
            $monthKey = $date->format('Ym');
            $timestamp = $date->toDateTimeString();
            $customerCode = 'DASHDEMO'.$monthKey;
            $customerName = 'Dashboard Demo Customer '.$date->format('M Y');

            DB::table('customers')->updateOrInsert(
                ['customer_code' => $customerCode],
                [
                    'name' => $customerName,
                    'email' => 'dashboard-demo-'.$monthKey.'@example.test',
                    'phone' => '000-000-'.substr($monthKey, -4),
                    'type' => 'Company',
                    'status' => ['Active', 'Prospect', 'Inactive'][$offset % 3],
                    'created_by' => $staffId,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $customerId = DB::table('customers')->where('customer_code', $customerCode)->value('id');
            $contactEmail = 'dashboard-contact-'.$monthKey.'@example.test';
            $contactName = 'Dashboard Demo Contact '.$date->format('M Y');

            DB::table('contacts')->updateOrInsert(
                ['email' => $contactEmail],
                [
                    'customer_id' => $customerId,
                    'name' => $contactName,
                    'position' => 'Demo Contact',
                    'phone' => '000-111-'.substr($monthKey, -4),
                    'is_primary' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $contactId = DB::table('contacts')->where('email', $contactEmail)->value('id');
            $subject = 'Dashboard Demo Activity '.$date->format('M Y');

            DB::table('activities')->updateOrInsert(
                ['subject' => $subject],
                [
                    'customer_id' => $customerId,
                    'contact_id' => $contactId,
                    'user_id' => $staffId,
                    'type' => $activityTypes[$offset % count($activityTypes)],
                    'description' => 'Demo activity for dashboard charts.',
                    'activity_at' => $timestamp,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $title = 'Dashboard Demo Completed Task '.$date->format('M Y');

            DB::table('tasks')->updateOrInsert(
                ['title' => $title],
                [
                    'customer_id' => $customerId,
                    'assigned_to' => $staffId,
                    'created_by' => $adminId,
                    'description' => 'Demo completed task for dashboard charts.',
                    'due_date' => $timestamp,
                    'priority' => $priorities[$offset % count($priorities)],
                    'status' => 'Completed',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }

        $this->command?->info('Created or refreshed dashboard demo customers, contacts, activities, and tasks for the last 12 months.');
    }
}
