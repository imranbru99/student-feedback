<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentFeedbackRecord;
use App\Models\StudentFeedbackParty;
use App\Models\StudentFeedbackCash;
use App\Models\StudentFeedbackCrew;
use App\Models\StudentFeedbackSupply;
use App\Models\StudentFeedbackDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Copperroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000357',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@student-feedback.test'],
            [
                'name' => 'Hana Tran Copperroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000003571',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@student-feedback.test'],
            [
                'name' => 'Kenji Nguyen Copperroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000003572',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperroom',
            'legal_name' => 'Copperroom Student Feedback',
            'tagline' => 'Student Feedback in Osaka',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '457 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000357',
            'company_email' => 'hello@student-feedback.test',
            'whatsapp' => '8100000357',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'COPP-0357',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StudentFeedbackRecord::query()->updateOrCreate(
            ['student_code' => 'Student Feedback record 1 · Hana Tran Copperroom · Copperroom'],
            [
                'student_code' => 'Student Feedback record 1 · Hana Tran Copperroom · Copperroom',
                'course_name' => 'Hana Tran Copperroom',
                'enrolled_on' => '2026-12-07',
                'session_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'source_name' => 'Hana Tran Copperroom'
            ]
        );
        StudentFeedbackRecord::query()->updateOrCreate(
            ['student_code' => 'Student Feedback record 2 · Kenji Nguyen Copperroom · Copperroom'],
            [
                'student_code' => 'Student Feedback record 2 · Kenji Nguyen Copperroom · Copperroom',
                'course_name' => 'Kenji Nguyen Copperroom',
                'enrolled_on' => '2026-12-08',
                'session_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'source_name' => 'Kenji Nguyen Copperroom'
            ]
        );
        StudentFeedbackRecord::query()->updateOrCreate(
            ['student_code' => 'Student Feedback record 3 · Mei Tran Copperroom · Copperroom'],
            [
                'student_code' => 'Student Feedback record 3 · Mei Tran Copperroom · Copperroom',
                'course_name' => 'Mei Tran Copperroom',
                'enrolled_on' => '2026-12-09',
                'session_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'source_name' => 'Mei Tran Copperroom'
            ]
        );
        StudentFeedbackRecord::query()->updateOrCreate(
            ['student_code' => 'Student Feedback record 4 · Sora Nguyen Copperroom · Copperroom'],
            [
                'student_code' => 'Student Feedback record 4 · Sora Nguyen Copperroom · Copperroom',
                'course_name' => 'Sora Nguyen Copperroom',
                'enrolled_on' => '2026-12-10',
                'session_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'source_name' => 'Sora Nguyen Copperroom'
            ]
        );
        StudentFeedbackParty::query()->updateOrCreate(
            ['learner_name' => 'Student Feedback party 1 · Minh Tran Copperroom · Copperroom'],
            [
                'learner_name' => 'Student Feedback party 1 · Minh Tran Copperroom · Copperroom',
                'guardian_name' => 'Minh Tran Copperroom',
                'attendance_pct' => 89,
                'enrolled_on' => '2026-12-07',
                'reference_code' => 'Osaka Reference 1',
                'source_name' => 'Minh Tran Copperroom'
            ]
        );
        StudentFeedbackParty::query()->updateOrCreate(
            ['learner_name' => 'Student Feedback party 2 · Aya Nguyen Copperroom · Copperroom'],
            [
                'learner_name' => 'Student Feedback party 2 · Aya Nguyen Copperroom · Copperroom',
                'guardian_name' => 'Aya Nguyen Copperroom',
                'attendance_pct' => 4,
                'enrolled_on' => '2026-12-08',
                'reference_code' => 'Osaka Reference 2',
                'source_name' => 'Aya Nguyen Copperroom'
            ]
        );
        StudentFeedbackParty::query()->updateOrCreate(
            ['learner_name' => 'Student Feedback party 3 · Wei Tran Copperroom · Copperroom'],
            [
                'learner_name' => 'Student Feedback party 3 · Wei Tran Copperroom · Copperroom',
                'guardian_name' => 'Wei Tran Copperroom',
                'attendance_pct' => 9,
                'enrolled_on' => '2026-12-09',
                'reference_code' => 'Osaka Reference 3',
                'source_name' => 'Wei Tran Copperroom'
            ]
        );
        StudentFeedbackParty::query()->updateOrCreate(
            ['learner_name' => 'Student Feedback party 4 · Haruto Nguyen Copperroom · Copperroom'],
            [
                'learner_name' => 'Student Feedback party 4 · Haruto Nguyen Copperroom · Copperroom',
                'guardian_name' => 'Haruto Nguyen Copperroom',
                'attendance_pct' => 14,
                'enrolled_on' => '2026-12-10',
                'reference_code' => 'Osaka Reference 4',
                'source_name' => 'Haruto Nguyen Copperroom'
            ]
        );
        StudentFeedbackCash::query()->updateOrCreate(
            ['currency_code' => 'Student Feedback cash 1 · Linh Tran Copperroom · Copperroom'],
            [
                'currency_code' => 'Student Feedback cash 1 · Linh Tran Copperroom · Copperroom',
                'due_on' => '2026-12-07',
                'net_amount' => 2045.00,
                'tax_amount' => 2045.00,
                'paid_amount' => 2045.00,
                'chase_on' => '2026-12-07'
            ]
        );
        StudentFeedbackCash::query()->updateOrCreate(
            ['currency_code' => 'Student Feedback cash 2 · Jiwoo Nguyen Copperroom · Copperroom'],
            [
                'currency_code' => 'Student Feedback cash 2 · Jiwoo Nguyen Copperroom · Copperroom',
                'due_on' => '2026-12-08',
                'net_amount' => 2069.00,
                'tax_amount' => 2069.00,
                'paid_amount' => 2069.00,
                'chase_on' => '2026-12-08'
            ]
        );
        StudentFeedbackCash::query()->updateOrCreate(
            ['currency_code' => 'Student Feedback cash 3 · An Tran Copperroom · Copperroom'],
            [
                'currency_code' => 'Student Feedback cash 3 · An Tran Copperroom · Copperroom',
                'due_on' => '2026-12-09',
                'net_amount' => 2093.00,
                'tax_amount' => 2093.00,
                'paid_amount' => 2093.00,
                'chase_on' => '2026-12-09'
            ]
        );
        StudentFeedbackCash::query()->updateOrCreate(
            ['currency_code' => 'Student Feedback cash 4 · Riku Nguyen Copperroom · Copperroom'],
            [
                'currency_code' => 'Student Feedback cash 4 · Riku Nguyen Copperroom · Copperroom',
                'due_on' => '2026-12-10',
                'net_amount' => 2117.00,
                'tax_amount' => 2117.00,
                'paid_amount' => 2117.00,
                'chase_on' => '2026-12-10'
            ]
        );
        StudentFeedbackCrew::query()->updateOrCreate(
            ['phone_no' => 'Student Feedback crew 1 · Hana Tran Copperroom · Copperroom'],
            [
                'phone_no' => 'Student Feedback crew 1 · Hana Tran Copperroom · Copperroom',
                'hours_week' => 89,
                'station_name' => 'Hana Tran Copperroom',
                'skill_name' => 'Hana Tran Copperroom',
                'language_name' => 'Hana Tran Copperroom',
                'hourly_rate' => 2056.00
            ]
        );
        StudentFeedbackCrew::query()->updateOrCreate(
            ['phone_no' => 'Student Feedback crew 2 · Kenji Nguyen Copperroom · Copperroom'],
            [
                'phone_no' => 'Student Feedback crew 2 · Kenji Nguyen Copperroom · Copperroom',
                'hours_week' => 4,
                'station_name' => 'Kenji Nguyen Copperroom',
                'skill_name' => 'Kenji Nguyen Copperroom',
                'language_name' => 'Kenji Nguyen Copperroom',
                'hourly_rate' => 2080.00
            ]
        );
        StudentFeedbackCrew::query()->updateOrCreate(
            ['phone_no' => 'Student Feedback crew 3 · Mei Tran Copperroom · Copperroom'],
            [
                'phone_no' => 'Student Feedback crew 3 · Mei Tran Copperroom · Copperroom',
                'hours_week' => 9,
                'station_name' => 'Mei Tran Copperroom',
                'skill_name' => 'Mei Tran Copperroom',
                'language_name' => 'Mei Tran Copperroom',
                'hourly_rate' => 2104.00
            ]
        );
        StudentFeedbackCrew::query()->updateOrCreate(
            ['phone_no' => 'Student Feedback crew 4 · Sora Nguyen Copperroom · Copperroom'],
            [
                'phone_no' => 'Student Feedback crew 4 · Sora Nguyen Copperroom · Copperroom',
                'hours_week' => 14,
                'station_name' => 'Sora Nguyen Copperroom',
                'skill_name' => 'Sora Nguyen Copperroom',
                'language_name' => 'Sora Nguyen Copperroom',
                'hourly_rate' => 2128.00
            ]
        );
        StudentFeedbackSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Feedback supply 1 · Minh Tran Copperroom · Copperroom'],
            [
                'contact_name' => 'Student Feedback supply 1 · Minh Tran Copperroom · Copperroom',
                'contract_until' => '2026-12-07',
                'tax_number' => 'Osaka Tax number 1',
                'currency_code' => 'Osaka Currency 1',
                'pack_qty' => 89,
                'last_cost' => 2067.00
            ]
        );
        StudentFeedbackSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Feedback supply 2 · Aya Nguyen Copperroom · Copperroom'],
            [
                'contact_name' => 'Student Feedback supply 2 · Aya Nguyen Copperroom · Copperroom',
                'contract_until' => '2026-12-08',
                'tax_number' => 'Osaka Tax number 2',
                'currency_code' => 'Osaka Currency 2',
                'pack_qty' => 4,
                'last_cost' => 2091.00
            ]
        );
        StudentFeedbackSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Feedback supply 3 · Wei Tran Copperroom · Copperroom'],
            [
                'contact_name' => 'Student Feedback supply 3 · Wei Tran Copperroom · Copperroom',
                'contract_until' => '2026-12-09',
                'tax_number' => 'Osaka Tax number 3',
                'currency_code' => 'Osaka Currency 3',
                'pack_qty' => 9,
                'last_cost' => 2115.00
            ]
        );
        StudentFeedbackSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Feedback supply 4 · Haruto Nguyen Copperroom · Copperroom'],
            [
                'contact_name' => 'Student Feedback supply 4 · Haruto Nguyen Copperroom · Copperroom',
                'contract_until' => '2026-12-10',
                'tax_number' => 'Osaka Tax number 4',
                'currency_code' => 'Osaka Currency 4',
                'pack_qty' => 14,
                'last_cost' => 2139.00
            ]
        );
        StudentFeedbackDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Feedback diary 1 · Linh Tran Copperroom · Copperroom'],
            [
                'owner_name' => 'Student Feedback diary 1 · Linh Tran Copperroom · Copperroom',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Student Feedback diary 1 · Linh Tran Copperroom · Copperroom is a education row for Copperroom in Osaka, Japan. The amount on this row is 2078.00 JPY. It belongs on the Diary · Copperroom book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Linh Tran Copperroom',
                'minutes_spent' => 89
            ]
        );
        StudentFeedbackDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Feedback diary 2 · Jiwoo Nguyen Copperroom · Copperroom'],
            [
                'owner_name' => 'Student Feedback diary 2 · Jiwoo Nguyen Copperroom · Copperroom',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Student Feedback diary 2 · Jiwoo Nguyen Copperroom · Copperroom is a education row for Copperroom in Osaka, Japan. The amount on this row is 2102.00 JPY. It belongs on the Diary · Copperroom book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Nguyen Copperroom',
                'minutes_spent' => 4
            ]
        );
        StudentFeedbackDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Feedback diary 3 · An Tran Copperroom · Copperroom'],
            [
                'owner_name' => 'Student Feedback diary 3 · An Tran Copperroom · Copperroom',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Student Feedback diary 3 · An Tran Copperroom · Copperroom is a education row for Copperroom in Osaka, Japan. The amount on this row is 2126.00 JPY. It belongs on the Diary · Copperroom book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'An Tran Copperroom',
                'minutes_spent' => 9
            ]
        );
        StudentFeedbackDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Feedback diary 4 · Riku Nguyen Copperroom · Copperroom'],
            [
                'owner_name' => 'Student Feedback diary 4 · Riku Nguyen Copperroom · Copperroom',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Student Feedback diary 4 · Riku Nguyen Copperroom · Copperroom is a education row for Copperroom in Osaka, Japan. The amount on this row is 2150.00 JPY. It belongs on the Diary · Copperroom book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Riku Nguyen Copperroom',
                'minutes_spent' => 14
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'student-feedback-open'],
            [
                'title' => 'How Copperroom opens Student Feedback',
                'excerpt' => 'Open Copperroom when the campus in Osaka needs Student Feedback handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Copperroom in Osaka runs Student Feedback from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'student-feedback-monday'],
            [
                'title' => 'Student Feedback Monday checklist',
                'category' => 'education',
                'body' => 'Open Student Feedback, then Money · Copperroom, then Diary · Copperroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
