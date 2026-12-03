<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RealEstateCrmRecord;
use App\Models\RealEstateCrmParty;
use App\Models\RealEstateCrmCash;
use App\Models\RealEstateCrmCrew;
use App\Models\RealEstateCrmSupply;
use App\Models\RealEstateCrmDiary;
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
                'name' => 'Atlastable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000405',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@real-estate-crm.test'],
            [
                'name' => 'Hana Tan Atlastable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000004051',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@real-estate-crm.test'],
            [
                'name' => 'Kenji Pham Atlastable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000004052',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlastable',
            'legal_name' => 'Atlastable Real Estate CRM',
            'tagline' => 'Real Estate CRM in Shanghai',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '505 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000405',
            'company_email' => 'hello@real-estate-crm.test',
            'whatsapp' => '8600000405',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'ATLA-0405',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RealEstateCrmRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate CRM record 1 · Hana Tan Atlastable · Atlastable'],
            [
                'property_code' => 'Real Estate CRM record 1 · Hana Tan Atlastable · Atlastable',
                'address_line' => 'Shanghai Address 1',
                'agent_name' => 'Hana Tan Atlastable',
                'opened_on' => '2026-12-01',
                'location_name' => 'Hana Tan Atlastable',
                'window_end' => '2026-12-01 08:15:00'
            ]
        );
        RealEstateCrmRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate CRM record 2 · Kenji Pham Atlastable · Atlastable'],
            [
                'property_code' => 'Real Estate CRM record 2 · Kenji Pham Atlastable · Atlastable',
                'address_line' => 'Shanghai Address 2',
                'agent_name' => 'Kenji Pham Atlastable',
                'opened_on' => '2026-12-02',
                'location_name' => 'Kenji Pham Atlastable',
                'window_end' => '2026-12-02 09:15:00'
            ]
        );
        RealEstateCrmRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate CRM record 3 · Mei Tan Atlastable · Atlastable'],
            [
                'property_code' => 'Real Estate CRM record 3 · Mei Tan Atlastable · Atlastable',
                'address_line' => 'Shanghai Address 3',
                'agent_name' => 'Mei Tan Atlastable',
                'opened_on' => '2026-12-03',
                'location_name' => 'Mei Tan Atlastable',
                'window_end' => '2026-12-03 10:15:00'
            ]
        );
        RealEstateCrmRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate CRM record 4 · Sora Pham Atlastable · Atlastable'],
            [
                'property_code' => 'Real Estate CRM record 4 · Sora Pham Atlastable · Atlastable',
                'address_line' => 'Shanghai Address 4',
                'agent_name' => 'Sora Pham Atlastable',
                'opened_on' => '2026-12-04',
                'location_name' => 'Sora Pham Atlastable',
                'window_end' => '2026-12-04 11:15:00'
            ]
        );
        RealEstateCrmParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate CRM party 1 · Minh Tan Atlastable · Atlastable'],
            [
                'account_name' => 'Real Estate CRM party 1 · Minh Tan Atlastable · Atlastable',
                'contact_name' => 'Minh Tan Atlastable',
                'since_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'quantity_count' => 47,
                'window_start' => '2026-12-01 08:15:00'
            ]
        );
        RealEstateCrmParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate CRM party 2 · Aya Pham Atlastable · Atlastable'],
            [
                'account_name' => 'Real Estate CRM party 2 · Aya Pham Atlastable · Atlastable',
                'contact_name' => 'Aya Pham Atlastable',
                'since_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'quantity_count' => 52,
                'window_start' => '2026-12-02 09:15:00'
            ]
        );
        RealEstateCrmParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate CRM party 3 · Wei Tan Atlastable · Atlastable'],
            [
                'account_name' => 'Real Estate CRM party 3 · Wei Tan Atlastable · Atlastable',
                'contact_name' => 'Wei Tan Atlastable',
                'since_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'quantity_count' => 57,
                'window_start' => '2026-12-03 10:15:00'
            ]
        );
        RealEstateCrmParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate CRM party 4 · Haruto Pham Atlastable · Atlastable'],
            [
                'account_name' => 'Real Estate CRM party 4 · Haruto Pham Atlastable · Atlastable',
                'contact_name' => 'Haruto Pham Atlastable',
                'since_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'quantity_count' => 62,
                'window_start' => '2026-12-04 11:15:00'
            ]
        );
        RealEstateCrmCash::query()->updateOrCreate(
            ['reference_code' => 'Real Estate CRM cash 1 · Linh Tan Atlastable · Atlastable'],
            [
                'reference_code' => 'Real Estate CRM cash 1 · Linh Tan Atlastable · Atlastable',
                'chase_on' => '2026-12-01',
                'money_note' => 'Real Estate CRM cash 1 · Linh Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 2957.00 CNY. It belongs on the Money · Atlastable book and is not reused by another application.',
                'net_amount' => 2957.00,
                'tax_amount' => 2957.00,
                'paid_amount' => 2957.00
            ]
        );
        RealEstateCrmCash::query()->updateOrCreate(
            ['reference_code' => 'Real Estate CRM cash 2 · Jiwoo Pham Atlastable · Atlastable'],
            [
                'reference_code' => 'Real Estate CRM cash 2 · Jiwoo Pham Atlastable · Atlastable',
                'chase_on' => '2026-12-02',
                'money_note' => 'Real Estate CRM cash 2 · Jiwoo Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 2981.00 CNY. It belongs on the Money · Atlastable book and is not reused by another application.',
                'net_amount' => 2981.00,
                'tax_amount' => 2981.00,
                'paid_amount' => 2981.00
            ]
        );
        RealEstateCrmCash::query()->updateOrCreate(
            ['reference_code' => 'Real Estate CRM cash 3 · An Tan Atlastable · Atlastable'],
            [
                'reference_code' => 'Real Estate CRM cash 3 · An Tan Atlastable · Atlastable',
                'chase_on' => '2026-12-03',
                'money_note' => 'Real Estate CRM cash 3 · An Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3005.00 CNY. It belongs on the Money · Atlastable book and is not reused by another application.',
                'net_amount' => 3005.00,
                'tax_amount' => 3005.00,
                'paid_amount' => 3005.00
            ]
        );
        RealEstateCrmCash::query()->updateOrCreate(
            ['reference_code' => 'Real Estate CRM cash 4 · Riku Pham Atlastable · Atlastable'],
            [
                'reference_code' => 'Real Estate CRM cash 4 · Riku Pham Atlastable · Atlastable',
                'chase_on' => '2026-12-04',
                'money_note' => 'Real Estate CRM cash 4 · Riku Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3029.00 CNY. It belongs on the Money · Atlastable book and is not reused by another application.',
                'net_amount' => 3029.00,
                'tax_amount' => 3029.00,
                'paid_amount' => 3029.00
            ]
        );
        RealEstateCrmCrew::query()->updateOrCreate(
            ['phone_no' => 'Real Estate CRM crew 1 · Hana Tan Atlastable · Atlastable'],
            [
                'phone_no' => 'Real Estate CRM crew 1 · Hana Tan Atlastable · Atlastable',
                'hired_on' => '2026-12-01',
                'skill_name' => 'Hana Tan Atlastable',
                'review_on' => '2026-12-01',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Tan Atlastable'
            ]
        );
        RealEstateCrmCrew::query()->updateOrCreate(
            ['phone_no' => 'Real Estate CRM crew 2 · Kenji Pham Atlastable · Atlastable'],
            [
                'phone_no' => 'Real Estate CRM crew 2 · Kenji Pham Atlastable · Atlastable',
                'hired_on' => '2026-12-02',
                'skill_name' => 'Kenji Pham Atlastable',
                'review_on' => '2026-12-02',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Pham Atlastable'
            ]
        );
        RealEstateCrmCrew::query()->updateOrCreate(
            ['phone_no' => 'Real Estate CRM crew 3 · Mei Tan Atlastable · Atlastable'],
            [
                'phone_no' => 'Real Estate CRM crew 3 · Mei Tan Atlastable · Atlastable',
                'hired_on' => '2026-12-03',
                'skill_name' => 'Mei Tan Atlastable',
                'review_on' => '2026-12-03',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Tan Atlastable'
            ]
        );
        RealEstateCrmCrew::query()->updateOrCreate(
            ['phone_no' => 'Real Estate CRM crew 4 · Sora Pham Atlastable · Atlastable'],
            [
                'phone_no' => 'Real Estate CRM crew 4 · Sora Pham Atlastable · Atlastable',
                'hired_on' => '2026-12-04',
                'skill_name' => 'Sora Pham Atlastable',
                'review_on' => '2026-12-04',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Pham Atlastable'
            ]
        );
        RealEstateCrmSupply::query()->updateOrCreate(
            ['tax_number' => 'Real Estate CRM supply 1 · Minh Tan Atlastable · Atlastable'],
            [
                'tax_number' => 'Real Estate CRM supply 1 · Minh Tan Atlastable · Atlastable',
                'last_cost' => 2979.00,
                'next_delivery' => '2026-12-01',
                'min_order' => 47,
                'contract_until' => '2026-12-01',
                'supply_note' => 'Real Estate CRM supply 1 · Minh Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 2979.00 CNY. It belongs on the Suppliers · Real Estate CRM book and is not reused by another application.'
            ]
        );
        RealEstateCrmSupply::query()->updateOrCreate(
            ['tax_number' => 'Real Estate CRM supply 2 · Aya Pham Atlastable · Atlastable'],
            [
                'tax_number' => 'Real Estate CRM supply 2 · Aya Pham Atlastable · Atlastable',
                'last_cost' => 3003.00,
                'next_delivery' => '2026-12-02',
                'min_order' => 52,
                'contract_until' => '2026-12-02',
                'supply_note' => 'Real Estate CRM supply 2 · Aya Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3003.00 CNY. It belongs on the Suppliers · Real Estate CRM book and is not reused by another application.'
            ]
        );
        RealEstateCrmSupply::query()->updateOrCreate(
            ['tax_number' => 'Real Estate CRM supply 3 · Wei Tan Atlastable · Atlastable'],
            [
                'tax_number' => 'Real Estate CRM supply 3 · Wei Tan Atlastable · Atlastable',
                'last_cost' => 3027.00,
                'next_delivery' => '2026-12-03',
                'min_order' => 57,
                'contract_until' => '2026-12-03',
                'supply_note' => 'Real Estate CRM supply 3 · Wei Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3027.00 CNY. It belongs on the Suppliers · Real Estate CRM book and is not reused by another application.'
            ]
        );
        RealEstateCrmSupply::query()->updateOrCreate(
            ['tax_number' => 'Real Estate CRM supply 4 · Haruto Pham Atlastable · Atlastable'],
            [
                'tax_number' => 'Real Estate CRM supply 4 · Haruto Pham Atlastable · Atlastable',
                'last_cost' => 3051.00,
                'next_delivery' => '2026-12-04',
                'min_order' => 62,
                'contract_until' => '2026-12-04',
                'supply_note' => 'Real Estate CRM supply 4 · Haruto Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3051.00 CNY. It belongs on the Suppliers · Real Estate CRM book and is not reused by another application.'
            ]
        );
        RealEstateCrmDiary::query()->updateOrCreate(
            ['location_name' => 'Real Estate CRM diary 1 · Linh Tan Atlastable · Atlastable'],
            [
                'location_name' => 'Real Estate CRM diary 1 · Linh Tan Atlastable · Atlastable',
                'severity' => 'info',
                'minutes_spent' => 47,
                'public_flag' => true,
                'next_step' => 'Shanghai Next step 1',
                'diary_note' => 'Real Estate CRM diary 1 · Linh Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 2990.00 CNY. It belongs on the Diary · Atlastable book and is not reused by another application.'
            ]
        );
        RealEstateCrmDiary::query()->updateOrCreate(
            ['location_name' => 'Real Estate CRM diary 2 · Jiwoo Pham Atlastable · Atlastable'],
            [
                'location_name' => 'Real Estate CRM diary 2 · Jiwoo Pham Atlastable · Atlastable',
                'severity' => 'watch',
                'minutes_spent' => 52,
                'public_flag' => false,
                'next_step' => 'Shanghai Next step 2',
                'diary_note' => 'Real Estate CRM diary 2 · Jiwoo Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3014.00 CNY. It belongs on the Diary · Atlastable book and is not reused by another application.'
            ]
        );
        RealEstateCrmDiary::query()->updateOrCreate(
            ['location_name' => 'Real Estate CRM diary 3 · An Tan Atlastable · Atlastable'],
            [
                'location_name' => 'Real Estate CRM diary 3 · An Tan Atlastable · Atlastable',
                'severity' => 'act',
                'minutes_spent' => 57,
                'public_flag' => true,
                'next_step' => 'Shanghai Next step 3',
                'diary_note' => 'Real Estate CRM diary 3 · An Tan Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3038.00 CNY. It belongs on the Diary · Atlastable book and is not reused by another application.'
            ]
        );
        RealEstateCrmDiary::query()->updateOrCreate(
            ['location_name' => 'Real Estate CRM diary 4 · Riku Pham Atlastable · Atlastable'],
            [
                'location_name' => 'Real Estate CRM diary 4 · Riku Pham Atlastable · Atlastable',
                'severity' => 'stop',
                'minutes_spent' => 62,
                'public_flag' => false,
                'next_step' => 'Shanghai Next step 4',
                'diary_note' => 'Real Estate CRM diary 4 · Riku Pham Atlastable · Atlastable is a real estate row for Atlastable in Shanghai, China. The amount on this row is 3062.00 CNY. It belongs on the Diary · Atlastable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'real-estate-crm-open'],
            [
                'title' => 'How Atlastable opens Real Estate CRM',
                'excerpt' => 'Open Atlastable when the portfolio in Shanghai needs Real Estate CRM handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Atlastable in Shanghai runs Real Estate CRM from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'real-estate-crm-monday'],
            [
                'title' => 'Real Estate CRM Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Real Estate CRM, then Money · Atlastable, then Diary · Atlastable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
