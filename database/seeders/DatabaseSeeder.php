<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AutoCrmRecord;
use App\Models\AutoCrmParty;
use App\Models\AutoCrmCash;
use App\Models\AutoCrmCrew;
use App\Models\AutoCrmSupply;
use App\Models\AutoCrmDiary;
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
                'name' => 'Keelloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000737',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@auto-crm.test'],
            [
                'name' => 'Amina Sultana Keelloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000007371',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@auto-crm.test'],
            [
                'name' => 'Yusuf Hossain Keelloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000007372',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelloft',
            'legal_name' => 'Keelloft Auto CRM',
            'tagline' => 'Auto CRM in Dhaka',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '837 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000737',
            'company_email' => 'hello@auto-crm.test',
            'whatsapp' => '88000000737',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'KEEL-0737',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AutoCrmRecord::query()->updateOrCreate(
            ['job_card' => 'Auto CRM record 1 · Amina Sultana Keelloft · Keelloft'],
            [
                'job_card' => 'Auto CRM record 1 · Amina Sultana Keelloft · Keelloft',
                'plate_no' => 'Dhaka Plate 1',
                'opened_on' => '2026-12-09',
                'window_end' => '2026-12-09 08:15:00',
                'renewal_on' => '2026-12-09',
                'sequence_no' => 19
            ]
        );
        AutoCrmRecord::query()->updateOrCreate(
            ['job_card' => 'Auto CRM record 2 · Yusuf Hossain Keelloft · Keelloft'],
            [
                'job_card' => 'Auto CRM record 2 · Yusuf Hossain Keelloft · Keelloft',
                'plate_no' => 'Dhaka Plate 2',
                'opened_on' => '2026-12-10',
                'window_end' => '2026-12-10 09:15:00',
                'renewal_on' => '2026-12-10',
                'sequence_no' => 24
            ]
        );
        AutoCrmRecord::query()->updateOrCreate(
            ['job_card' => 'Auto CRM record 3 · Noor Sultana Keelloft · Keelloft'],
            [
                'job_card' => 'Auto CRM record 3 · Noor Sultana Keelloft · Keelloft',
                'plate_no' => 'Dhaka Plate 3',
                'opened_on' => '2026-12-11',
                'window_end' => '2026-12-11 10:15:00',
                'renewal_on' => '2026-12-11',
                'sequence_no' => 29
            ]
        );
        AutoCrmRecord::query()->updateOrCreate(
            ['job_card' => 'Auto CRM record 4 · Farid Hossain Keelloft · Keelloft'],
            [
                'job_card' => 'Auto CRM record 4 · Farid Hossain Keelloft · Keelloft',
                'plate_no' => 'Dhaka Plate 4',
                'opened_on' => '2026-12-12',
                'window_end' => '2026-12-12 11:15:00',
                'renewal_on' => '2026-12-12',
                'sequence_no' => 34
            ]
        );
        AutoCrmParty::query()->updateOrCreate(
            ['account_name' => 'Auto CRM party 1 · Hana Sultana Keelloft · Keelloft'],
            [
                'account_name' => 'Auto CRM party 1 · Hana Sultana Keelloft · Keelloft',
                'contact_name' => 'Hana Sultana Keelloft',
                'due_on' => '2026-12-09',
                'priority_band' => 'low',
                'window_end' => '2026-12-09 08:15:00',
                'condition_note' => 'Auto CRM party 1 · Hana Sultana Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4454.00 BDT. It belongs on the Accounts · Auto CRM book and is not reused by another application.'
            ]
        );
        AutoCrmParty::query()->updateOrCreate(
            ['account_name' => 'Auto CRM party 2 · Imran Hossain Keelloft · Keelloft'],
            [
                'account_name' => 'Auto CRM party 2 · Imran Hossain Keelloft · Keelloft',
                'contact_name' => 'Imran Hossain Keelloft',
                'due_on' => '2026-12-10',
                'priority_band' => 'normal',
                'window_end' => '2026-12-10 09:15:00',
                'condition_note' => 'Auto CRM party 2 · Imran Hossain Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4478.00 BDT. It belongs on the Accounts · Auto CRM book and is not reused by another application.'
            ]
        );
        AutoCrmParty::query()->updateOrCreate(
            ['account_name' => 'Auto CRM party 3 · Sadia Sultana Keelloft · Keelloft'],
            [
                'account_name' => 'Auto CRM party 3 · Sadia Sultana Keelloft · Keelloft',
                'contact_name' => 'Sadia Sultana Keelloft',
                'due_on' => '2026-12-11',
                'priority_band' => 'high',
                'window_end' => '2026-12-11 10:15:00',
                'condition_note' => 'Auto CRM party 3 · Sadia Sultana Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4502.00 BDT. It belongs on the Accounts · Auto CRM book and is not reused by another application.'
            ]
        );
        AutoCrmParty::query()->updateOrCreate(
            ['account_name' => 'Auto CRM party 4 · Rahim Hossain Keelloft · Keelloft'],
            [
                'account_name' => 'Auto CRM party 4 · Rahim Hossain Keelloft · Keelloft',
                'contact_name' => 'Rahim Hossain Keelloft',
                'due_on' => '2026-12-12',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-12 11:15:00',
                'condition_note' => 'Auto CRM party 4 · Rahim Hossain Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4526.00 BDT. It belongs on the Accounts · Auto CRM book and is not reused by another application.'
            ]
        );
        AutoCrmCash::query()->updateOrCreate(
            ['payer_name' => 'Auto CRM cash 1 · Lamia Sultana Keelloft · Keelloft'],
            [
                'payer_name' => 'Auto CRM cash 1 · Lamia Sultana Keelloft · Keelloft',
                'paid_amount' => 4465.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        AutoCrmCash::query()->updateOrCreate(
            ['payer_name' => 'Auto CRM cash 2 · Kabir Hossain Keelloft · Keelloft'],
            [
                'payer_name' => 'Auto CRM cash 2 · Kabir Hossain Keelloft · Keelloft',
                'paid_amount' => 4489.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        AutoCrmCash::query()->updateOrCreate(
            ['payer_name' => 'Auto CRM cash 3 · Nusrat Sultana Keelloft · Keelloft'],
            [
                'payer_name' => 'Auto CRM cash 3 · Nusrat Sultana Keelloft · Keelloft',
                'paid_amount' => 4513.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        AutoCrmCash::query()->updateOrCreate(
            ['payer_name' => 'Auto CRM cash 4 · Tariq Hossain Keelloft · Keelloft'],
            [
                'payer_name' => 'Auto CRM cash 4 · Tariq Hossain Keelloft · Keelloft',
                'paid_amount' => 4537.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        AutoCrmCrew::query()->updateOrCreate(
            ['role_title' => 'Auto CRM crew 1 · Amina Sultana Keelloft · Keelloft'],
            [
                'role_title' => 'Auto CRM crew 1 · Amina Sultana Keelloft · Keelloft',
                'active_crew' => true,
                'station_name' => 'Amina Sultana Keelloft',
                'review_on' => '2026-12-09',
                'overtime_ok' => true,
                'language_name' => 'Amina Sultana Keelloft'
            ]
        );
        AutoCrmCrew::query()->updateOrCreate(
            ['role_title' => 'Auto CRM crew 2 · Yusuf Hossain Keelloft · Keelloft'],
            [
                'role_title' => 'Auto CRM crew 2 · Yusuf Hossain Keelloft · Keelloft',
                'active_crew' => false,
                'station_name' => 'Yusuf Hossain Keelloft',
                'review_on' => '2026-12-10',
                'overtime_ok' => false,
                'language_name' => 'Yusuf Hossain Keelloft'
            ]
        );
        AutoCrmCrew::query()->updateOrCreate(
            ['role_title' => 'Auto CRM crew 3 · Noor Sultana Keelloft · Keelloft'],
            [
                'role_title' => 'Auto CRM crew 3 · Noor Sultana Keelloft · Keelloft',
                'active_crew' => true,
                'station_name' => 'Noor Sultana Keelloft',
                'review_on' => '2026-12-11',
                'overtime_ok' => true,
                'language_name' => 'Noor Sultana Keelloft'
            ]
        );
        AutoCrmCrew::query()->updateOrCreate(
            ['role_title' => 'Auto CRM crew 4 · Farid Hossain Keelloft · Keelloft'],
            [
                'role_title' => 'Auto CRM crew 4 · Farid Hossain Keelloft · Keelloft',
                'active_crew' => false,
                'station_name' => 'Farid Hossain Keelloft',
                'review_on' => '2026-12-12',
                'overtime_ok' => false,
                'language_name' => 'Farid Hossain Keelloft'
            ]
        );
        AutoCrmSupply::query()->updateOrCreate(
            ['sku_code' => 'Auto CRM supply 1 · Hana Sultana Keelloft · Keelloft'],
            [
                'sku_code' => 'Auto CRM supply 1 · Hana Sultana Keelloft · Keelloft',
                'pack_qty' => 19,
                'last_cost' => 4487.00,
                'lead_days' => 19,
                'contact_name' => 'Hana Sultana Keelloft',
                'currency_code' => 'Dhaka Currency 1'
            ]
        );
        AutoCrmSupply::query()->updateOrCreate(
            ['sku_code' => 'Auto CRM supply 2 · Imran Hossain Keelloft · Keelloft'],
            [
                'sku_code' => 'Auto CRM supply 2 · Imran Hossain Keelloft · Keelloft',
                'pack_qty' => 24,
                'last_cost' => 4511.00,
                'lead_days' => 24,
                'contact_name' => 'Imran Hossain Keelloft',
                'currency_code' => 'Dhaka Currency 2'
            ]
        );
        AutoCrmSupply::query()->updateOrCreate(
            ['sku_code' => 'Auto CRM supply 3 · Sadia Sultana Keelloft · Keelloft'],
            [
                'sku_code' => 'Auto CRM supply 3 · Sadia Sultana Keelloft · Keelloft',
                'pack_qty' => 29,
                'last_cost' => 4535.00,
                'lead_days' => 29,
                'contact_name' => 'Sadia Sultana Keelloft',
                'currency_code' => 'Dhaka Currency 3'
            ]
        );
        AutoCrmSupply::query()->updateOrCreate(
            ['sku_code' => 'Auto CRM supply 4 · Rahim Hossain Keelloft · Keelloft'],
            [
                'sku_code' => 'Auto CRM supply 4 · Rahim Hossain Keelloft · Keelloft',
                'pack_qty' => 34,
                'last_cost' => 4559.00,
                'lead_days' => 34,
                'contact_name' => 'Rahim Hossain Keelloft',
                'currency_code' => 'Dhaka Currency 4'
            ]
        );
        AutoCrmDiary::query()->updateOrCreate(
            ['owner_name' => 'Auto CRM diary 1 · Lamia Sultana Keelloft · Keelloft'],
            [
                'owner_name' => 'Auto CRM diary 1 · Lamia Sultana Keelloft · Keelloft',
                'location_name' => 'Lamia Sultana Keelloft',
                'attachment_ref' => 'Dhaka File reference 1',
                'next_step' => 'Dhaka Next step 1',
                'diary_note' => 'Auto CRM diary 1 · Lamia Sultana Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4498.00 BDT. It belongs on the Diary · Keelloft book and is not reused by another application.',
                'happened_at' => '2026-12-09 08:15:00'
            ]
        );
        AutoCrmDiary::query()->updateOrCreate(
            ['owner_name' => 'Auto CRM diary 2 · Kabir Hossain Keelloft · Keelloft'],
            [
                'owner_name' => 'Auto CRM diary 2 · Kabir Hossain Keelloft · Keelloft',
                'location_name' => 'Kabir Hossain Keelloft',
                'attachment_ref' => 'Dhaka File reference 2',
                'next_step' => 'Dhaka Next step 2',
                'diary_note' => 'Auto CRM diary 2 · Kabir Hossain Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4522.00 BDT. It belongs on the Diary · Keelloft book and is not reused by another application.',
                'happened_at' => '2026-12-10 09:15:00'
            ]
        );
        AutoCrmDiary::query()->updateOrCreate(
            ['owner_name' => 'Auto CRM diary 3 · Nusrat Sultana Keelloft · Keelloft'],
            [
                'owner_name' => 'Auto CRM diary 3 · Nusrat Sultana Keelloft · Keelloft',
                'location_name' => 'Nusrat Sultana Keelloft',
                'attachment_ref' => 'Dhaka File reference 3',
                'next_step' => 'Dhaka Next step 3',
                'diary_note' => 'Auto CRM diary 3 · Nusrat Sultana Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4546.00 BDT. It belongs on the Diary · Keelloft book and is not reused by another application.',
                'happened_at' => '2026-12-11 10:15:00'
            ]
        );
        AutoCrmDiary::query()->updateOrCreate(
            ['owner_name' => 'Auto CRM diary 4 · Tariq Hossain Keelloft · Keelloft'],
            [
                'owner_name' => 'Auto CRM diary 4 · Tariq Hossain Keelloft · Keelloft',
                'location_name' => 'Tariq Hossain Keelloft',
                'attachment_ref' => 'Dhaka File reference 4',
                'next_step' => 'Dhaka Next step 4',
                'diary_note' => 'Auto CRM diary 4 · Tariq Hossain Keelloft · Keelloft is a automotive row for Keelloft in Dhaka, Bangladesh. The amount on this row is 4570.00 BDT. It belongs on the Diary · Keelloft book and is not reused by another application.',
                'happened_at' => '2026-12-12 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'auto-crm-open'],
            [
                'title' => 'How Keelloft opens Auto CRM',
                'excerpt' => 'Auto CRM is the operating desk Keelloft uses in Dhaka for automotive work: customers, stock, money, and the people on the garage.',
                'body' => 'Keelloft in Dhaka runs Auto CRM from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'auto-crm-monday'],
            [
                'title' => 'Auto CRM Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Auto CRM, then Money · Keelloft, then Diary · Keelloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
