<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalMarketingRecord;
use App\Models\ProfessionalMarketingParty;
use App\Models\ProfessionalMarketingCash;
use App\Models\ProfessionalMarketingCrew;
use App\Models\ProfessionalMarketingSupply;
use App\Models\ProfessionalMarketingDiary;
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
                'name' => 'Lanterngate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000638',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-marketing.test'],
            [
                'name' => 'Hana Kim Lanterngate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000006381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-marketing.test'],
            [
                'name' => 'Kenji Park Lanterngate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000006382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanterngate',
            'legal_name' => 'Lanterngate Professional Marketing',
            'tagline' => 'Professional Marketing in Penang',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '738 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000638',
            'company_email' => 'hello@professional-marketing.test',
            'whatsapp' => '6000000638',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'LANT-0638',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalMarketingRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Marketing record 1 · Hana Kim Lanterngate · Lanterngate'],
            [
                'matter_code' => 'Professional Marketing record 1 · Hana Kim Lanterngate · Lanterngate',
                'opened_on' => '2026-12-18',
                'hours_logged' => 2562.00,
                'fee_amount' => 2562.00,
                'external_ref' => 'Penang External reference 1',
                'sequence_no' => 10
            ]
        );
        ProfessionalMarketingRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Marketing record 2 · Kenji Park Lanterngate · Lanterngate'],
            [
                'matter_code' => 'Professional Marketing record 2 · Kenji Park Lanterngate · Lanterngate',
                'opened_on' => '2026-12-19',
                'hours_logged' => 2586.00,
                'fee_amount' => 2586.00,
                'external_ref' => 'Penang External reference 2',
                'sequence_no' => 15
            ]
        );
        ProfessionalMarketingRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Marketing record 3 · Mei Kim Lanterngate · Lanterngate'],
            [
                'matter_code' => 'Professional Marketing record 3 · Mei Kim Lanterngate · Lanterngate',
                'opened_on' => '2026-12-20',
                'hours_logged' => 2610.00,
                'fee_amount' => 2610.00,
                'external_ref' => 'Penang External reference 3',
                'sequence_no' => 20
            ]
        );
        ProfessionalMarketingRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Marketing record 4 · Sora Park Lanterngate · Lanterngate'],
            [
                'matter_code' => 'Professional Marketing record 4 · Sora Park Lanterngate · Lanterngate',
                'opened_on' => '2026-12-21',
                'hours_logged' => 2634.00,
                'fee_amount' => 2634.00,
                'external_ref' => 'Penang External reference 4',
                'sequence_no' => 25
            ]
        );
        ProfessionalMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Professional Marketing party 1 · Minh Kim Lanterngate · Lanterngate'],
            [
                'account_name' => 'Professional Marketing party 1 · Minh Kim Lanterngate · Lanterngate',
                'contact_name' => 'Minh Kim Lanterngate',
                'reference_code' => 'Penang Reference 1',
                'window_start' => '2026-12-18 08:15:00',
                'window_end' => '2026-12-18 08:15:00',
                'source_name' => 'Minh Kim Lanterngate'
            ]
        );
        ProfessionalMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Professional Marketing party 2 · Aya Park Lanterngate · Lanterngate'],
            [
                'account_name' => 'Professional Marketing party 2 · Aya Park Lanterngate · Lanterngate',
                'contact_name' => 'Aya Park Lanterngate',
                'reference_code' => 'Penang Reference 2',
                'window_start' => '2026-12-19 09:15:00',
                'window_end' => '2026-12-19 09:15:00',
                'source_name' => 'Aya Park Lanterngate'
            ]
        );
        ProfessionalMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Professional Marketing party 3 · Wei Kim Lanterngate · Lanterngate'],
            [
                'account_name' => 'Professional Marketing party 3 · Wei Kim Lanterngate · Lanterngate',
                'contact_name' => 'Wei Kim Lanterngate',
                'reference_code' => 'Penang Reference 3',
                'window_start' => '2026-12-20 10:15:00',
                'window_end' => '2026-12-20 10:15:00',
                'source_name' => 'Wei Kim Lanterngate'
            ]
        );
        ProfessionalMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Professional Marketing party 4 · Haruto Park Lanterngate · Lanterngate'],
            [
                'account_name' => 'Professional Marketing party 4 · Haruto Park Lanterngate · Lanterngate',
                'contact_name' => 'Haruto Park Lanterngate',
                'reference_code' => 'Penang Reference 4',
                'window_start' => '2026-12-21 11:15:00',
                'window_end' => '2026-12-21 11:15:00',
                'source_name' => 'Haruto Park Lanterngate'
            ]
        );
        ProfessionalMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Marketing cash 1 · Linh Kim Lanterngate · Lanterngate'],
            [
                'payer_name' => 'Professional Marketing cash 1 · Linh Kim Lanterngate · Lanterngate',
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'tax_amount' => 2584.00,
                'reference_code' => 'Penang Reference 1',
                'receipt_sent' => true
            ]
        );
        ProfessionalMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Marketing cash 2 · Jiwoo Park Lanterngate · Lanterngate'],
            [
                'payer_name' => 'Professional Marketing cash 2 · Jiwoo Park Lanterngate · Lanterngate',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'tax_amount' => 2608.00,
                'reference_code' => 'Penang Reference 2',
                'receipt_sent' => false
            ]
        );
        ProfessionalMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Marketing cash 3 · An Kim Lanterngate · Lanterngate'],
            [
                'payer_name' => 'Professional Marketing cash 3 · An Kim Lanterngate · Lanterngate',
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'tax_amount' => 2632.00,
                'reference_code' => 'Penang Reference 3',
                'receipt_sent' => true
            ]
        );
        ProfessionalMarketingCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Marketing cash 4 · Riku Park Lanterngate · Lanterngate'],
            [
                'payer_name' => 'Professional Marketing cash 4 · Riku Park Lanterngate · Lanterngate',
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'tax_amount' => 2656.00,
                'reference_code' => 'Penang Reference 4',
                'receipt_sent' => false
            ]
        );
        ProfessionalMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Marketing crew 1 · Hana Kim Lanterngate · Lanterngate'],
            [
                'role_title' => 'Professional Marketing crew 1 · Hana Kim Lanterngate · Lanterngate',
                'shift_name' => 'open',
                'hourly_rate' => 2595.00,
                'overtime_ok' => true,
                'badge_code' => 'Penang Badge 1',
                'emergency_name' => 'Hana Kim Lanterngate'
            ]
        );
        ProfessionalMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Marketing crew 2 · Kenji Park Lanterngate · Lanterngate'],
            [
                'role_title' => 'Professional Marketing crew 2 · Kenji Park Lanterngate · Lanterngate',
                'shift_name' => 'mid',
                'hourly_rate' => 2619.00,
                'overtime_ok' => false,
                'badge_code' => 'Penang Badge 2',
                'emergency_name' => 'Kenji Park Lanterngate'
            ]
        );
        ProfessionalMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Marketing crew 3 · Mei Kim Lanterngate · Lanterngate'],
            [
                'role_title' => 'Professional Marketing crew 3 · Mei Kim Lanterngate · Lanterngate',
                'shift_name' => 'close',
                'hourly_rate' => 2643.00,
                'overtime_ok' => true,
                'badge_code' => 'Penang Badge 3',
                'emergency_name' => 'Mei Kim Lanterngate'
            ]
        );
        ProfessionalMarketingCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Marketing crew 4 · Sora Park Lanterngate · Lanterngate'],
            [
                'role_title' => 'Professional Marketing crew 4 · Sora Park Lanterngate · Lanterngate',
                'shift_name' => 'night',
                'hourly_rate' => 2667.00,
                'overtime_ok' => false,
                'badge_code' => 'Penang Badge 4',
                'emergency_name' => 'Sora Park Lanterngate'
            ]
        );
        ProfessionalMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Marketing supply 1 · Minh Kim Lanterngate · Lanterngate'],
            [
                'item_name' => 'Professional Marketing supply 1 · Minh Kim Lanterngate · Lanterngate',
                'sku_code' => 'Penang Supplier SKU 1',
                'last_cost' => 2606.00,
                'contact_name' => 'Minh Kim Lanterngate',
                'quality_ok' => true,
                'tax_number' => 'Penang Tax number 1'
            ]
        );
        ProfessionalMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Marketing supply 2 · Aya Park Lanterngate · Lanterngate'],
            [
                'item_name' => 'Professional Marketing supply 2 · Aya Park Lanterngate · Lanterngate',
                'sku_code' => 'Penang Supplier SKU 2',
                'last_cost' => 2630.00,
                'contact_name' => 'Aya Park Lanterngate',
                'quality_ok' => false,
                'tax_number' => 'Penang Tax number 2'
            ]
        );
        ProfessionalMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Marketing supply 3 · Wei Kim Lanterngate · Lanterngate'],
            [
                'item_name' => 'Professional Marketing supply 3 · Wei Kim Lanterngate · Lanterngate',
                'sku_code' => 'Penang Supplier SKU 3',
                'last_cost' => 2654.00,
                'contact_name' => 'Wei Kim Lanterngate',
                'quality_ok' => true,
                'tax_number' => 'Penang Tax number 3'
            ]
        );
        ProfessionalMarketingSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Marketing supply 4 · Haruto Park Lanterngate · Lanterngate'],
            [
                'item_name' => 'Professional Marketing supply 4 · Haruto Park Lanterngate · Lanterngate',
                'sku_code' => 'Penang Supplier SKU 4',
                'last_cost' => 2678.00,
                'contact_name' => 'Haruto Park Lanterngate',
                'quality_ok' => false,
                'tax_number' => 'Penang Tax number 4'
            ]
        );
        ProfessionalMarketingDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Marketing diary 1 · Linh Kim Lanterngate · Lanterngate'],
            [
                'witness_name' => 'Professional Marketing diary 1 · Linh Kim Lanterngate · Lanterngate',
                'attachment_ref' => 'Penang File reference 1',
                'next_step' => 'Penang Next step 1',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 08:15:00',
                'follow_up_on' => '2026-12-18'
            ]
        );
        ProfessionalMarketingDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Marketing diary 2 · Jiwoo Park Lanterngate · Lanterngate'],
            [
                'witness_name' => 'Professional Marketing diary 2 · Jiwoo Park Lanterngate · Lanterngate',
                'attachment_ref' => 'Penang File reference 2',
                'next_step' => 'Penang Next step 2',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 09:15:00',
                'follow_up_on' => '2026-12-19'
            ]
        );
        ProfessionalMarketingDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Marketing diary 3 · An Kim Lanterngate · Lanterngate'],
            [
                'witness_name' => 'Professional Marketing diary 3 · An Kim Lanterngate · Lanterngate',
                'attachment_ref' => 'Penang File reference 3',
                'next_step' => 'Penang Next step 3',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 10:15:00',
                'follow_up_on' => '2026-12-20'
            ]
        );
        ProfessionalMarketingDiary::query()->updateOrCreate(
            ['witness_name' => 'Professional Marketing diary 4 · Riku Park Lanterngate · Lanterngate'],
            [
                'witness_name' => 'Professional Marketing diary 4 · Riku Park Lanterngate · Lanterngate',
                'attachment_ref' => 'Penang File reference 4',
                'next_step' => 'Penang Next step 4',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 11:15:00',
                'follow_up_on' => '2026-12-21'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-marketing-open'],
            [
                'title' => 'How Lanterngate opens Professional Marketing',
                'excerpt' => 'Penang is where Lanterngate put Professional Marketing. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lanterngate in Penang runs Professional Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-marketing-monday'],
            [
                'title' => 'Professional Marketing Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Marketing, then Money · Lanterngate, then Diary · Lanterngate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
