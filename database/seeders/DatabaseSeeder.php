<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WarrantyManagerRecord;
use App\Models\WarrantyManagerParty;
use App\Models\WarrantyManagerCash;
use App\Models\WarrantyManagerCrew;
use App\Models\WarrantyManagerSupply;
use App\Models\WarrantyManagerDiary;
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
                'name' => 'Beaconbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000778',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@warranty-manager.test'],
            [
                'name' => 'Hana Kim Beaconbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000007781',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@warranty-manager.test'],
            [
                'name' => 'Kenji Park Beaconbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000007782',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconbarn',
            'legal_name' => 'Beaconbarn Warranty Manager',
            'tagline' => 'Warranty Manager in Bangkok',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '878 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000778',
            'company_email' => 'hello@warranty-manager.test',
            'whatsapp' => '6600000778',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'BEAC-0778',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WarrantyManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Warranty Manager record 1 · Hana Kim Beaconbarn · Beaconbarn'],
            [
                'job_card' => 'Warranty Manager record 1 · Hana Kim Beaconbarn · Beaconbarn',
                'plate_no' => 'Bangkok Plate 1',
                'priority_band' => 'low',
                'channel_name' => 'Hana Kim Beaconbarn',
                'approved_flag' => true,
                'source_name' => 'Hana Kim Beaconbarn'
            ]
        );
        WarrantyManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Warranty Manager record 2 · Kenji Park Beaconbarn · Beaconbarn'],
            [
                'job_card' => 'Warranty Manager record 2 · Kenji Park Beaconbarn · Beaconbarn',
                'plate_no' => 'Bangkok Plate 2',
                'priority_band' => 'normal',
                'channel_name' => 'Kenji Park Beaconbarn',
                'approved_flag' => false,
                'source_name' => 'Kenji Park Beaconbarn'
            ]
        );
        WarrantyManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Warranty Manager record 3 · Mei Kim Beaconbarn · Beaconbarn'],
            [
                'job_card' => 'Warranty Manager record 3 · Mei Kim Beaconbarn · Beaconbarn',
                'plate_no' => 'Bangkok Plate 3',
                'priority_band' => 'high',
                'channel_name' => 'Mei Kim Beaconbarn',
                'approved_flag' => true,
                'source_name' => 'Mei Kim Beaconbarn'
            ]
        );
        WarrantyManagerRecord::query()->updateOrCreate(
            ['job_card' => 'Warranty Manager record 4 · Sora Park Beaconbarn · Beaconbarn'],
            [
                'job_card' => 'Warranty Manager record 4 · Sora Park Beaconbarn · Beaconbarn',
                'plate_no' => 'Bangkok Plate 4',
                'priority_band' => 'urgent',
                'channel_name' => 'Sora Park Beaconbarn',
                'approved_flag' => false,
                'source_name' => 'Sora Park Beaconbarn'
            ]
        );
        WarrantyManagerParty::query()->updateOrCreate(
            ['account_name' => 'Warranty Manager party 1 · Minh Kim Beaconbarn · Beaconbarn'],
            [
                'account_name' => 'Warranty Manager party 1 · Minh Kim Beaconbarn · Beaconbarn',
                'contact_name' => 'Minh Kim Beaconbarn',
                'priority_band' => 'low',
                'quantity_count' => 60,
                'tax_amount' => 433.00,
                'condition_note' => 'Warranty Manager party 1 · Minh Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 433.00 THB. It belongs on the Accounts · Warranty Manager book and is not reused by another application.'
            ]
        );
        WarrantyManagerParty::query()->updateOrCreate(
            ['account_name' => 'Warranty Manager party 2 · Aya Park Beaconbarn · Beaconbarn'],
            [
                'account_name' => 'Warranty Manager party 2 · Aya Park Beaconbarn · Beaconbarn',
                'contact_name' => 'Aya Park Beaconbarn',
                'priority_band' => 'normal',
                'quantity_count' => 65,
                'tax_amount' => 457.00,
                'condition_note' => 'Warranty Manager party 2 · Aya Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 457.00 THB. It belongs on the Accounts · Warranty Manager book and is not reused by another application.'
            ]
        );
        WarrantyManagerParty::query()->updateOrCreate(
            ['account_name' => 'Warranty Manager party 3 · Wei Kim Beaconbarn · Beaconbarn'],
            [
                'account_name' => 'Warranty Manager party 3 · Wei Kim Beaconbarn · Beaconbarn',
                'contact_name' => 'Wei Kim Beaconbarn',
                'priority_band' => 'high',
                'quantity_count' => 70,
                'tax_amount' => 481.00,
                'condition_note' => 'Warranty Manager party 3 · Wei Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 481.00 THB. It belongs on the Accounts · Warranty Manager book and is not reused by another application.'
            ]
        );
        WarrantyManagerParty::query()->updateOrCreate(
            ['account_name' => 'Warranty Manager party 4 · Haruto Park Beaconbarn · Beaconbarn'],
            [
                'account_name' => 'Warranty Manager party 4 · Haruto Park Beaconbarn · Beaconbarn',
                'contact_name' => 'Haruto Park Beaconbarn',
                'priority_band' => 'urgent',
                'quantity_count' => 75,
                'tax_amount' => 505.00,
                'condition_note' => 'Warranty Manager party 4 · Haruto Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 505.00 THB. It belongs on the Accounts · Warranty Manager book and is not reused by another application.'
            ]
        );
        WarrantyManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Warranty Manager cash 1 · Linh Kim Beaconbarn · Beaconbarn'],
            [
                'currency_code' => 'Warranty Manager cash 1 · Linh Kim Beaconbarn · Beaconbarn',
                'approved_flag' => true,
                'money_note' => 'Warranty Manager cash 1 · Linh Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 444.00 THB. It belongs on the Money · Beaconbarn book and is not reused by another application.',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'money_state' => 'draft'
            ]
        );
        WarrantyManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Warranty Manager cash 2 · Jiwoo Park Beaconbarn · Beaconbarn'],
            [
                'currency_code' => 'Warranty Manager cash 2 · Jiwoo Park Beaconbarn · Beaconbarn',
                'approved_flag' => false,
                'money_note' => 'Warranty Manager cash 2 · Jiwoo Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 468.00 THB. It belongs on the Money · Beaconbarn book and is not reused by another application.',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'money_state' => 'sent'
            ]
        );
        WarrantyManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Warranty Manager cash 3 · An Kim Beaconbarn · Beaconbarn'],
            [
                'currency_code' => 'Warranty Manager cash 3 · An Kim Beaconbarn · Beaconbarn',
                'approved_flag' => true,
                'money_note' => 'Warranty Manager cash 3 · An Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 492.00 THB. It belongs on the Money · Beaconbarn book and is not reused by another application.',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'money_state' => 'partial'
            ]
        );
        WarrantyManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Warranty Manager cash 4 · Riku Park Beaconbarn · Beaconbarn'],
            [
                'currency_code' => 'Warranty Manager cash 4 · Riku Park Beaconbarn · Beaconbarn',
                'approved_flag' => false,
                'money_note' => 'Warranty Manager cash 4 · Riku Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 516.00 THB. It belongs on the Money · Beaconbarn book and is not reused by another application.',
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'money_state' => 'paid'
            ]
        );
        WarrantyManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Warranty Manager crew 1 · Hana Kim Beaconbarn · Beaconbarn'],
            [
                'phone_no' => 'Warranty Manager crew 1 · Hana Kim Beaconbarn · Beaconbarn',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Hana Kim Beaconbarn',
                'badge_code' => 'Bangkok Badge 1',
                'crew_note' => 'Warranty Manager crew 1 · Hana Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 455.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'shift_name' => 'open'
            ]
        );
        WarrantyManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Warranty Manager crew 2 · Kenji Park Beaconbarn · Beaconbarn'],
            [
                'phone_no' => 'Warranty Manager crew 2 · Kenji Park Beaconbarn · Beaconbarn',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Kenji Park Beaconbarn',
                'badge_code' => 'Bangkok Badge 2',
                'crew_note' => 'Warranty Manager crew 2 · Kenji Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 479.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'shift_name' => 'mid'
            ]
        );
        WarrantyManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Warranty Manager crew 3 · Mei Kim Beaconbarn · Beaconbarn'],
            [
                'phone_no' => 'Warranty Manager crew 3 · Mei Kim Beaconbarn · Beaconbarn',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Mei Kim Beaconbarn',
                'badge_code' => 'Bangkok Badge 3',
                'crew_note' => 'Warranty Manager crew 3 · Mei Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 503.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'shift_name' => 'close'
            ]
        );
        WarrantyManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Warranty Manager crew 4 · Sora Park Beaconbarn · Beaconbarn'],
            [
                'phone_no' => 'Warranty Manager crew 4 · Sora Park Beaconbarn · Beaconbarn',
                'hired_on' => '2026-12-26',
                'skill_name' => 'Sora Park Beaconbarn',
                'badge_code' => 'Bangkok Badge 4',
                'crew_note' => 'Warranty Manager crew 4 · Sora Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 527.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.',
                'shift_name' => 'night'
            ]
        );
        WarrantyManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Warranty Manager supply 1 · Minh Kim Beaconbarn · Beaconbarn'],
            [
                'sku_code' => 'Warranty Manager supply 1 · Minh Kim Beaconbarn · Beaconbarn',
                'last_cost' => 466.00,
                'preferred' => true,
                'min_order' => 60,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        WarrantyManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Warranty Manager supply 2 · Aya Park Beaconbarn · Beaconbarn'],
            [
                'sku_code' => 'Warranty Manager supply 2 · Aya Park Beaconbarn · Beaconbarn',
                'last_cost' => 490.00,
                'preferred' => false,
                'min_order' => 65,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        WarrantyManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Warranty Manager supply 3 · Wei Kim Beaconbarn · Beaconbarn'],
            [
                'sku_code' => 'Warranty Manager supply 3 · Wei Kim Beaconbarn · Beaconbarn',
                'last_cost' => 514.00,
                'preferred' => true,
                'min_order' => 70,
                'contract_until' => '2026-12-25',
                'quality_ok' => true
            ]
        );
        WarrantyManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Warranty Manager supply 4 · Haruto Park Beaconbarn · Beaconbarn'],
            [
                'sku_code' => 'Warranty Manager supply 4 · Haruto Park Beaconbarn · Beaconbarn',
                'last_cost' => 538.00,
                'preferred' => false,
                'min_order' => 75,
                'contract_until' => '2026-12-26',
                'quality_ok' => false
            ]
        );
        WarrantyManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Warranty Manager diary 1 · Linh Kim Beaconbarn · Beaconbarn'],
            [
                'witness_name' => 'Warranty Manager diary 1 · Linh Kim Beaconbarn · Beaconbarn',
                'diary_note' => 'Warranty Manager diary 1 · Linh Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 477.00 THB. It belongs on the Diary · Beaconbarn book and is not reused by another application.',
                'happened_at' => '2026-12-23 08:15:00',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        WarrantyManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Warranty Manager diary 2 · Jiwoo Park Beaconbarn · Beaconbarn'],
            [
                'witness_name' => 'Warranty Manager diary 2 · Jiwoo Park Beaconbarn · Beaconbarn',
                'diary_note' => 'Warranty Manager diary 2 · Jiwoo Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 501.00 THB. It belongs on the Diary · Beaconbarn book and is not reused by another application.',
                'happened_at' => '2026-12-24 09:15:00',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        WarrantyManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Warranty Manager diary 3 · An Kim Beaconbarn · Beaconbarn'],
            [
                'witness_name' => 'Warranty Manager diary 3 · An Kim Beaconbarn · Beaconbarn',
                'diary_note' => 'Warranty Manager diary 3 · An Kim Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 525.00 THB. It belongs on the Diary · Beaconbarn book and is not reused by another application.',
                'happened_at' => '2026-12-25 10:15:00',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        WarrantyManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Warranty Manager diary 4 · Riku Park Beaconbarn · Beaconbarn'],
            [
                'witness_name' => 'Warranty Manager diary 4 · Riku Park Beaconbarn · Beaconbarn',
                'diary_note' => 'Warranty Manager diary 4 · Riku Park Beaconbarn · Beaconbarn is a automotive row for Beaconbarn in Bangkok, Thailand. The amount on this row is 549.00 THB. It belongs on the Diary · Beaconbarn book and is not reused by another application.',
                'happened_at' => '2026-12-26 11:15:00',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'warranty-manager-open'],
            [
                'title' => 'How Beaconbarn opens Warranty Manager',
                'excerpt' => 'In Bangkok, Beaconbarn runs Warranty Manager as the daily book of the garage, from the first quote to the paid invoice.',
                'body' => 'Beaconbarn in Bangkok runs Warranty Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'warranty-manager-monday'],
            [
                'title' => 'Warranty Manager Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Warranty Manager, then Money · Beaconbarn, then Diary · Beaconbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
