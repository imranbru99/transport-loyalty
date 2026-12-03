<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportLoyaltyRecord;
use App\Models\TransportLoyaltyParty;
use App\Models\TransportLoyaltyCash;
use App\Models\TransportLoyaltyCrew;
use App\Models\TransportLoyaltySupply;
use App\Models\TransportLoyaltyDiary;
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
                'name' => 'Timberline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000496',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-loyalty.test'],
            [
                'name' => 'Hana Suzuki Timberline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000004961',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-loyalty.test'],
            [
                'name' => 'Kenji Sato Timberline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000004962',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberline',
            'legal_name' => 'Timberline Transport Loyalty',
            'tagline' => 'Transport Loyalty in Busan',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '596 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000496',
            'company_email' => 'hello@transport-loyalty.test',
            'whatsapp' => '8200000496',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'TIMB-0496',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Transport Loyalty record 1 · Hana Suzuki Timberline · Timberline'],
            [
                'member_code' => 'Transport Loyalty record 1 · Hana Suzuki Timberline · Timberline',
                'points_balance' => 48,
                'joined_on' => '2026-12-11',
                'trip_cost' => 4664.00,
                'delivered' => true,
                'reference_code' => 'Busan Reference 1'
            ]
        );
        TransportLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Transport Loyalty record 2 · Kenji Sato Timberline · Timberline'],
            [
                'member_code' => 'Transport Loyalty record 2 · Kenji Sato Timberline · Timberline',
                'points_balance' => 53,
                'joined_on' => '2026-12-12',
                'trip_cost' => 4688.00,
                'delivered' => false,
                'reference_code' => 'Busan Reference 2'
            ]
        );
        TransportLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Transport Loyalty record 3 · Mei Suzuki Timberline · Timberline'],
            [
                'member_code' => 'Transport Loyalty record 3 · Mei Suzuki Timberline · Timberline',
                'points_balance' => 58,
                'joined_on' => '2026-12-13',
                'trip_cost' => 4712.00,
                'delivered' => true,
                'reference_code' => 'Busan Reference 3'
            ]
        );
        TransportLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Transport Loyalty record 4 · Sora Sato Timberline · Timberline'],
            [
                'member_code' => 'Transport Loyalty record 4 · Sora Sato Timberline · Timberline',
                'points_balance' => 63,
                'joined_on' => '2026-12-14',
                'trip_cost' => 4736.00,
                'delivered' => false,
                'reference_code' => 'Busan Reference 4'
            ]
        );
        TransportLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Transport Loyalty party 1 · Minh Suzuki Timberline · Timberline'],
            [
                'account_name' => 'Transport Loyalty party 1 · Minh Suzuki Timberline · Timberline',
                'contact_name' => 'Minh Suzuki Timberline',
                'credit_ok' => true,
                'channel_name' => 'Minh Suzuki Timberline',
                'handler_name' => 'Minh Suzuki Timberline',
                'window_start' => '2026-12-11 08:15:00'
            ]
        );
        TransportLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Transport Loyalty party 2 · Aya Sato Timberline · Timberline'],
            [
                'account_name' => 'Transport Loyalty party 2 · Aya Sato Timberline · Timberline',
                'contact_name' => 'Aya Sato Timberline',
                'credit_ok' => false,
                'channel_name' => 'Aya Sato Timberline',
                'handler_name' => 'Aya Sato Timberline',
                'window_start' => '2026-12-12 09:15:00'
            ]
        );
        TransportLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Transport Loyalty party 3 · Wei Suzuki Timberline · Timberline'],
            [
                'account_name' => 'Transport Loyalty party 3 · Wei Suzuki Timberline · Timberline',
                'contact_name' => 'Wei Suzuki Timberline',
                'credit_ok' => true,
                'channel_name' => 'Wei Suzuki Timberline',
                'handler_name' => 'Wei Suzuki Timberline',
                'window_start' => '2026-12-13 10:15:00'
            ]
        );
        TransportLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Transport Loyalty party 4 · Haruto Sato Timberline · Timberline'],
            [
                'account_name' => 'Transport Loyalty party 4 · Haruto Sato Timberline · Timberline',
                'contact_name' => 'Haruto Sato Timberline',
                'credit_ok' => false,
                'channel_name' => 'Haruto Sato Timberline',
                'handler_name' => 'Haruto Sato Timberline',
                'window_start' => '2026-12-14 11:15:00'
            ]
        );
        TransportLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Transport Loyalty cash 1 · Linh Suzuki Timberline · Timberline'],
            [
                'money_title' => 'Transport Loyalty cash 1 · Linh Suzuki Timberline · Timberline',
                'payer_name' => 'Linh Suzuki Timberline',
                'net_amount' => 4686.00,
                'currency_code' => 'Busan Currency 1',
                'approved_flag' => true,
                'money_note' => 'Transport Loyalty cash 1 · Linh Suzuki Timberline · Timberline is a transport row for Timberline in Busan, South Korea. The amount on this row is 4686.00 KRW. It belongs on the Money · Timberline book and is not reused by another application.'
            ]
        );
        TransportLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Transport Loyalty cash 2 · Jiwoo Sato Timberline · Timberline'],
            [
                'money_title' => 'Transport Loyalty cash 2 · Jiwoo Sato Timberline · Timberline',
                'payer_name' => 'Jiwoo Sato Timberline',
                'net_amount' => 4710.00,
                'currency_code' => 'Busan Currency 2',
                'approved_flag' => false,
                'money_note' => 'Transport Loyalty cash 2 · Jiwoo Sato Timberline · Timberline is a transport row for Timberline in Busan, South Korea. The amount on this row is 4710.00 KRW. It belongs on the Money · Timberline book and is not reused by another application.'
            ]
        );
        TransportLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Transport Loyalty cash 3 · An Suzuki Timberline · Timberline'],
            [
                'money_title' => 'Transport Loyalty cash 3 · An Suzuki Timberline · Timberline',
                'payer_name' => 'An Suzuki Timberline',
                'net_amount' => 4734.00,
                'currency_code' => 'Busan Currency 3',
                'approved_flag' => true,
                'money_note' => 'Transport Loyalty cash 3 · An Suzuki Timberline · Timberline is a transport row for Timberline in Busan, South Korea. The amount on this row is 4734.00 KRW. It belongs on the Money · Timberline book and is not reused by another application.'
            ]
        );
        TransportLoyaltyCash::query()->updateOrCreate(
            ['money_title' => 'Transport Loyalty cash 4 · Riku Sato Timberline · Timberline'],
            [
                'money_title' => 'Transport Loyalty cash 4 · Riku Sato Timberline · Timberline',
                'payer_name' => 'Riku Sato Timberline',
                'net_amount' => 4758.00,
                'currency_code' => 'Busan Currency 4',
                'approved_flag' => false,
                'money_note' => 'Transport Loyalty cash 4 · Riku Sato Timberline · Timberline is a transport row for Timberline in Busan, South Korea. The amount on this row is 4758.00 KRW. It belongs on the Money · Timberline book and is not reused by another application.'
            ]
        );
        TransportLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Loyalty crew 1 · Hana Suzuki Timberline · Timberline'],
            [
                'crew_name' => 'Transport Loyalty crew 1 · Hana Suzuki Timberline · Timberline',
                'role_title' => 'Busan Role title 1',
                'hours_week' => 48,
                'active_crew' => true,
                'skill_name' => 'Hana Suzuki Timberline',
                'badge_code' => 'Busan Badge 1'
            ]
        );
        TransportLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Loyalty crew 2 · Kenji Sato Timberline · Timberline'],
            [
                'crew_name' => 'Transport Loyalty crew 2 · Kenji Sato Timberline · Timberline',
                'role_title' => 'Busan Role title 2',
                'hours_week' => 53,
                'active_crew' => false,
                'skill_name' => 'Kenji Sato Timberline',
                'badge_code' => 'Busan Badge 2'
            ]
        );
        TransportLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Loyalty crew 3 · Mei Suzuki Timberline · Timberline'],
            [
                'crew_name' => 'Transport Loyalty crew 3 · Mei Suzuki Timberline · Timberline',
                'role_title' => 'Busan Role title 3',
                'hours_week' => 58,
                'active_crew' => true,
                'skill_name' => 'Mei Suzuki Timberline',
                'badge_code' => 'Busan Badge 3'
            ]
        );
        TransportLoyaltyCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Loyalty crew 4 · Sora Sato Timberline · Timberline'],
            [
                'crew_name' => 'Transport Loyalty crew 4 · Sora Sato Timberline · Timberline',
                'role_title' => 'Busan Role title 4',
                'hours_week' => 63,
                'active_crew' => false,
                'skill_name' => 'Sora Sato Timberline',
                'badge_code' => 'Busan Badge 4'
            ]
        );
        TransportLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Loyalty supply 1 · Minh Suzuki Timberline · Timberline'],
            [
                'supplier_name' => 'Transport Loyalty supply 1 · Minh Suzuki Timberline · Timberline',
                'item_name' => 'Minh Suzuki Timberline',
                'contact_name' => 'Minh Suzuki Timberline',
                'min_order' => 48,
                'contract_until' => '2026-12-11',
                'quality_ok' => true
            ]
        );
        TransportLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Loyalty supply 2 · Aya Sato Timberline · Timberline'],
            [
                'supplier_name' => 'Transport Loyalty supply 2 · Aya Sato Timberline · Timberline',
                'item_name' => 'Aya Sato Timberline',
                'contact_name' => 'Aya Sato Timberline',
                'min_order' => 53,
                'contract_until' => '2026-12-12',
                'quality_ok' => false
            ]
        );
        TransportLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Loyalty supply 3 · Wei Suzuki Timberline · Timberline'],
            [
                'supplier_name' => 'Transport Loyalty supply 3 · Wei Suzuki Timberline · Timberline',
                'item_name' => 'Wei Suzuki Timberline',
                'contact_name' => 'Wei Suzuki Timberline',
                'min_order' => 58,
                'contract_until' => '2026-12-13',
                'quality_ok' => true
            ]
        );
        TransportLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Loyalty supply 4 · Haruto Sato Timberline · Timberline'],
            [
                'supplier_name' => 'Transport Loyalty supply 4 · Haruto Sato Timberline · Timberline',
                'item_name' => 'Haruto Sato Timberline',
                'contact_name' => 'Haruto Sato Timberline',
                'min_order' => 63,
                'contract_until' => '2026-12-14',
                'quality_ok' => false
            ]
        );
        TransportLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Loyalty diary 1 · Linh Suzuki Timberline · Timberline'],
            [
                'entry_title' => 'Transport Loyalty diary 1 · Linh Suzuki Timberline · Timberline',
                'happened_at' => '2026-12-11 08:15:00',
                'owner_name' => 'Linh Suzuki Timberline',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        TransportLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Loyalty diary 2 · Jiwoo Sato Timberline · Timberline'],
            [
                'entry_title' => 'Transport Loyalty diary 2 · Jiwoo Sato Timberline · Timberline',
                'happened_at' => '2026-12-12 09:15:00',
                'owner_name' => 'Jiwoo Sato Timberline',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        TransportLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Loyalty diary 3 · An Suzuki Timberline · Timberline'],
            [
                'entry_title' => 'Transport Loyalty diary 3 · An Suzuki Timberline · Timberline',
                'happened_at' => '2026-12-13 10:15:00',
                'owner_name' => 'An Suzuki Timberline',
                'follow_up_on' => '2026-12-13',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        TransportLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Loyalty diary 4 · Riku Sato Timberline · Timberline'],
            [
                'entry_title' => 'Transport Loyalty diary 4 · Riku Sato Timberline · Timberline',
                'happened_at' => '2026-12-14 11:15:00',
                'owner_name' => 'Riku Sato Timberline',
                'follow_up_on' => '2026-12-14',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-loyalty-open'],
            [
                'title' => 'How Timberline opens Transport Loyalty',
                'excerpt' => 'Timberline in Busan: For transport in Busan, Timberline uses Transport Loyalty instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Timberline in Busan runs Transport Loyalty from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-loyalty-monday'],
            [
                'title' => 'Transport Loyalty Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Loyalty, then Money · Timberline, then Diary · Timberline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
