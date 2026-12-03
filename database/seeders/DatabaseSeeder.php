<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyLoyaltyRecord;
use App\Models\PropertyLoyaltyParty;
use App\Models\PropertyLoyaltyCash;
use App\Models\PropertyLoyaltyCrew;
use App\Models\PropertyLoyaltySupply;
use App\Models\PropertyLoyaltyDiary;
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
                'name' => 'Umbertable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000447',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-loyalty.test'],
            [
                'name' => 'Amara Nkrumah Umbertable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000004471',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-loyalty.test'],
            [
                'name' => 'Chika Mensah Umbertable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000004472',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umbertable',
            'legal_name' => 'Umbertable Property Loyalty',
            'tagline' => 'Property Loyalty in Johannesburg',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '547 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000447',
            'company_email' => 'hello@property-loyalty.test',
            'whatsapp' => '2700000447',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'UMBE-0447',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Property Loyalty record 1 · Amara Nkrumah Umbertable · Umbertable'],
            [
                'member_code' => 'Property Loyalty record 1 · Amara Nkrumah Umbertable · Umbertable',
                'points_balance' => 89,
                'tier_name' => 'guest',
                'money_amount' => 3733.00,
                'tax_amount' => 3733.00,
                'source_name' => 'Amara Nkrumah Umbertable'
            ]
        );
        PropertyLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Property Loyalty record 2 · Chika Mensah Umbertable · Umbertable'],
            [
                'member_code' => 'Property Loyalty record 2 · Chika Mensah Umbertable · Umbertable',
                'points_balance' => 4,
                'tier_name' => 'silver',
                'money_amount' => 3757.00,
                'tax_amount' => 3757.00,
                'source_name' => 'Chika Mensah Umbertable'
            ]
        );
        PropertyLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Property Loyalty record 3 · Kwame Nkrumah Umbertable · Umbertable'],
            [
                'member_code' => 'Property Loyalty record 3 · Kwame Nkrumah Umbertable · Umbertable',
                'points_balance' => 9,
                'tier_name' => 'gold',
                'money_amount' => 3781.00,
                'tax_amount' => 3781.00,
                'source_name' => 'Kwame Nkrumah Umbertable'
            ]
        );
        PropertyLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'Property Loyalty record 4 · Amina Mensah Umbertable · Umbertable'],
            [
                'member_code' => 'Property Loyalty record 4 · Amina Mensah Umbertable · Umbertable',
                'points_balance' => 14,
                'tier_name' => 'house',
                'money_amount' => 3805.00,
                'tax_amount' => 3805.00,
                'source_name' => 'Amina Mensah Umbertable'
            ]
        );
        PropertyLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Property Loyalty party 1 · Jelani Nkrumah Umbertable · Umbertable'],
            [
                'account_name' => 'Property Loyalty party 1 · Jelani Nkrumah Umbertable · Umbertable',
                'contact_name' => 'Jelani Nkrumah Umbertable',
                'credit_ok' => true,
                'account_note' => 'Property Loyalty party 1 · Jelani Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3744.00 ZAR. It belongs on the Accounts · Property Loyalty book and is not reused by another application.',
                'priority_band' => 'low',
                'balance_due' => 3744.00
            ]
        );
        PropertyLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Property Loyalty party 2 · Zuri Mensah Umbertable · Umbertable'],
            [
                'account_name' => 'Property Loyalty party 2 · Zuri Mensah Umbertable · Umbertable',
                'contact_name' => 'Zuri Mensah Umbertable',
                'credit_ok' => false,
                'account_note' => 'Property Loyalty party 2 · Zuri Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3768.00 ZAR. It belongs on the Accounts · Property Loyalty book and is not reused by another application.',
                'priority_band' => 'normal',
                'balance_due' => 3768.00
            ]
        );
        PropertyLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Property Loyalty party 3 · Kofi Nkrumah Umbertable · Umbertable'],
            [
                'account_name' => 'Property Loyalty party 3 · Kofi Nkrumah Umbertable · Umbertable',
                'contact_name' => 'Kofi Nkrumah Umbertable',
                'credit_ok' => true,
                'account_note' => 'Property Loyalty party 3 · Kofi Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3792.00 ZAR. It belongs on the Accounts · Property Loyalty book and is not reused by another application.',
                'priority_band' => 'high',
                'balance_due' => 3792.00
            ]
        );
        PropertyLoyaltyParty::query()->updateOrCreate(
            ['account_name' => 'Property Loyalty party 4 · Ayo Mensah Umbertable · Umbertable'],
            [
                'account_name' => 'Property Loyalty party 4 · Ayo Mensah Umbertable · Umbertable',
                'contact_name' => 'Ayo Mensah Umbertable',
                'credit_ok' => false,
                'account_note' => 'Property Loyalty party 4 · Ayo Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3816.00 ZAR. It belongs on the Accounts · Property Loyalty book and is not reused by another application.',
                'priority_band' => 'urgent',
                'balance_due' => 3816.00
            ]
        );
        PropertyLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Property Loyalty cash 1 · Imani Nkrumah Umbertable · Umbertable'],
            [
                'reference_code' => 'Property Loyalty cash 1 · Imani Nkrumah Umbertable · Umbertable',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 1',
                'approved_flag' => true,
                'paid_amount' => 3755.00,
                'method_name' => 'cash'
            ]
        );
        PropertyLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Property Loyalty cash 2 · Thabo Mensah Umbertable · Umbertable'],
            [
                'reference_code' => 'Property Loyalty cash 2 · Thabo Mensah Umbertable · Umbertable',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 2',
                'approved_flag' => false,
                'paid_amount' => 3779.00,
                'method_name' => 'card'
            ]
        );
        PropertyLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Property Loyalty cash 3 · Nia Nkrumah Umbertable · Umbertable'],
            [
                'reference_code' => 'Property Loyalty cash 3 · Nia Nkrumah Umbertable · Umbertable',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 3',
                'approved_flag' => true,
                'paid_amount' => 3803.00,
                'method_name' => 'transfer'
            ]
        );
        PropertyLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'Property Loyalty cash 4 · Sefu Mensah Umbertable · Umbertable'],
            [
                'reference_code' => 'Property Loyalty cash 4 · Sefu Mensah Umbertable · Umbertable',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 4',
                'approved_flag' => false,
                'paid_amount' => 3827.00,
                'method_name' => 'credit'
            ]
        );
        PropertyLoyaltyCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Loyalty crew 1 · Amara Nkrumah Umbertable · Umbertable'],
            [
                'badge_code' => 'Property Loyalty crew 1 · Amara Nkrumah Umbertable · Umbertable',
                'crew_note' => 'Property Loyalty crew 1 · Amara Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3766.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.',
                'language_name' => 'Amara Nkrumah Umbertable',
                'active_crew' => true,
                'review_on' => '2026-12-16',
                'overtime_ok' => true
            ]
        );
        PropertyLoyaltyCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Loyalty crew 2 · Chika Mensah Umbertable · Umbertable'],
            [
                'badge_code' => 'Property Loyalty crew 2 · Chika Mensah Umbertable · Umbertable',
                'crew_note' => 'Property Loyalty crew 2 · Chika Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3790.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.',
                'language_name' => 'Chika Mensah Umbertable',
                'active_crew' => false,
                'review_on' => '2026-12-17',
                'overtime_ok' => false
            ]
        );
        PropertyLoyaltyCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Loyalty crew 3 · Kwame Nkrumah Umbertable · Umbertable'],
            [
                'badge_code' => 'Property Loyalty crew 3 · Kwame Nkrumah Umbertable · Umbertable',
                'crew_note' => 'Property Loyalty crew 3 · Kwame Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3814.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.',
                'language_name' => 'Kwame Nkrumah Umbertable',
                'active_crew' => true,
                'review_on' => '2026-12-18',
                'overtime_ok' => true
            ]
        );
        PropertyLoyaltyCrew::query()->updateOrCreate(
            ['badge_code' => 'Property Loyalty crew 4 · Amina Mensah Umbertable · Umbertable'],
            [
                'badge_code' => 'Property Loyalty crew 4 · Amina Mensah Umbertable · Umbertable',
                'crew_note' => 'Property Loyalty crew 4 · Amina Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3838.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.',
                'language_name' => 'Amina Mensah Umbertable',
                'active_crew' => false,
                'review_on' => '2026-12-19',
                'overtime_ok' => false
            ]
        );
        PropertyLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Property Loyalty supply 1 · Jelani Nkrumah Umbertable · Umbertable'],
            [
                'supplier_name' => 'Property Loyalty supply 1 · Jelani Nkrumah Umbertable · Umbertable',
                'item_name' => 'Jelani Nkrumah Umbertable',
                'sku_code' => 'Johannesburg Supplier SKU 1',
                'last_cost' => 3777.00,
                'contact_name' => 'Jelani Nkrumah Umbertable',
                'tax_number' => 'Johannesburg Tax number 1'
            ]
        );
        PropertyLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Property Loyalty supply 2 · Zuri Mensah Umbertable · Umbertable'],
            [
                'supplier_name' => 'Property Loyalty supply 2 · Zuri Mensah Umbertable · Umbertable',
                'item_name' => 'Zuri Mensah Umbertable',
                'sku_code' => 'Johannesburg Supplier SKU 2',
                'last_cost' => 3801.00,
                'contact_name' => 'Zuri Mensah Umbertable',
                'tax_number' => 'Johannesburg Tax number 2'
            ]
        );
        PropertyLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Property Loyalty supply 3 · Kofi Nkrumah Umbertable · Umbertable'],
            [
                'supplier_name' => 'Property Loyalty supply 3 · Kofi Nkrumah Umbertable · Umbertable',
                'item_name' => 'Kofi Nkrumah Umbertable',
                'sku_code' => 'Johannesburg Supplier SKU 3',
                'last_cost' => 3825.00,
                'contact_name' => 'Kofi Nkrumah Umbertable',
                'tax_number' => 'Johannesburg Tax number 3'
            ]
        );
        PropertyLoyaltySupply::query()->updateOrCreate(
            ['supplier_name' => 'Property Loyalty supply 4 · Ayo Mensah Umbertable · Umbertable'],
            [
                'supplier_name' => 'Property Loyalty supply 4 · Ayo Mensah Umbertable · Umbertable',
                'item_name' => 'Ayo Mensah Umbertable',
                'sku_code' => 'Johannesburg Supplier SKU 4',
                'last_cost' => 3849.00,
                'contact_name' => 'Ayo Mensah Umbertable',
                'tax_number' => 'Johannesburg Tax number 4'
            ]
        );
        PropertyLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Loyalty diary 1 · Imani Nkrumah Umbertable · Umbertable'],
            [
                'entry_title' => 'Property Loyalty diary 1 · Imani Nkrumah Umbertable · Umbertable',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 08:15:00',
                'entry_body' => 'Property Loyalty diary 1 · Imani Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3788.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.',
                'next_step' => 'Johannesburg Next step 1',
                'diary_note' => 'Property Loyalty diary 1 · Imani Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3788.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.'
            ]
        );
        PropertyLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Loyalty diary 2 · Thabo Mensah Umbertable · Umbertable'],
            [
                'entry_title' => 'Property Loyalty diary 2 · Thabo Mensah Umbertable · Umbertable',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 09:15:00',
                'entry_body' => 'Property Loyalty diary 2 · Thabo Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3812.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.',
                'next_step' => 'Johannesburg Next step 2',
                'diary_note' => 'Property Loyalty diary 2 · Thabo Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3812.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.'
            ]
        );
        PropertyLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Loyalty diary 3 · Nia Nkrumah Umbertable · Umbertable'],
            [
                'entry_title' => 'Property Loyalty diary 3 · Nia Nkrumah Umbertable · Umbertable',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 10:15:00',
                'entry_body' => 'Property Loyalty diary 3 · Nia Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3836.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.',
                'next_step' => 'Johannesburg Next step 3',
                'diary_note' => 'Property Loyalty diary 3 · Nia Nkrumah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3836.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.'
            ]
        );
        PropertyLoyaltyDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Loyalty diary 4 · Sefu Mensah Umbertable · Umbertable'],
            [
                'entry_title' => 'Property Loyalty diary 4 · Sefu Mensah Umbertable · Umbertable',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 11:15:00',
                'entry_body' => 'Property Loyalty diary 4 · Sefu Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3860.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.',
                'next_step' => 'Johannesburg Next step 4',
                'diary_note' => 'Property Loyalty diary 4 · Sefu Mensah Umbertable · Umbertable is a real estate row for Umbertable in Johannesburg, South Africa. The amount on this row is 3860.00 ZAR. It belongs on the Diary · Umbertable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-loyalty-open'],
            [
                'title' => 'How Umbertable opens Property Loyalty',
                'excerpt' => 'Umbertable\'s Property Loyalty is the real estate record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Umbertable in Johannesburg runs Property Loyalty from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-loyalty-monday'],
            [
                'title' => 'Property Loyalty Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Loyalty, then Money · Umbertable, then Diary · Umbertable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
