<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MobilePosRecord;
use App\Models\MobilePosParty;
use App\Models\MobilePosCash;
use App\Models\MobilePosCrew;
use App\Models\MobilePosSupply;
use App\Models\MobilePosDiary;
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
                'name' => 'Northworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000051',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@mobile-pos.test'],
            [
                'name' => 'Amina Rahman Northworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000000511',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@mobile-pos.test'],
            [
                'name' => 'Yusuf Khan Northworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000000512',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northworks',
            'legal_name' => 'Northworks Mobile POS',
            'tagline' => 'Mobile POS in Colombo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '151 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000051',
            'company_email' => 'hello@mobile-pos.test',
            'whatsapp' => '9400000051',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'NORT-0051',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MobilePosRecord::query()->updateOrCreate(
            ['counter_name' => 'Mobile POS record 1 · Amina Rahman Northworks · Northworks'],
            [
                'counter_name' => 'Mobile POS record 1 · Amina Rahman Northworks · Northworks',
                'sku_code' => 'Colombo SKU 1',
                'aisle_code' => 'Colombo Aisle 1',
                'taxable_item' => true,
                'priority_band' => 'low',
                'channel_name' => 'Amina Rahman Northworks'
            ]
        );
        MobilePosRecord::query()->updateOrCreate(
            ['counter_name' => 'Mobile POS record 2 · Yusuf Khan Northworks · Northworks'],
            [
                'counter_name' => 'Mobile POS record 2 · Yusuf Khan Northworks · Northworks',
                'sku_code' => 'Colombo SKU 2',
                'aisle_code' => 'Colombo Aisle 2',
                'taxable_item' => false,
                'priority_band' => 'normal',
                'channel_name' => 'Yusuf Khan Northworks'
            ]
        );
        MobilePosRecord::query()->updateOrCreate(
            ['counter_name' => 'Mobile POS record 3 · Noor Rahman Northworks · Northworks'],
            [
                'counter_name' => 'Mobile POS record 3 · Noor Rahman Northworks · Northworks',
                'sku_code' => 'Colombo SKU 3',
                'aisle_code' => 'Colombo Aisle 3',
                'taxable_item' => true,
                'priority_band' => 'high',
                'channel_name' => 'Noor Rahman Northworks'
            ]
        );
        MobilePosRecord::query()->updateOrCreate(
            ['counter_name' => 'Mobile POS record 4 · Farid Khan Northworks · Northworks'],
            [
                'counter_name' => 'Mobile POS record 4 · Farid Khan Northworks · Northworks',
                'sku_code' => 'Colombo SKU 4',
                'aisle_code' => 'Colombo Aisle 4',
                'taxable_item' => false,
                'priority_band' => 'urgent',
                'channel_name' => 'Farid Khan Northworks'
            ]
        );
        MobilePosParty::query()->updateOrCreate(
            ['shopper_name' => 'Mobile POS party 1 · Hana Rahman Northworks · Northworks'],
            [
                'shopper_name' => 'Mobile POS party 1 · Hana Rahman Northworks · Northworks',
                'loyalty_code' => 'Colombo Loyalty code 1',
                'visit_count' => 53,
                'last_visit_on' => '2026-12-25',
                'opted_in' => true,
                'window_end' => '2026-12-25 08:15:00'
            ]
        );
        MobilePosParty::query()->updateOrCreate(
            ['shopper_name' => 'Mobile POS party 2 · Imran Khan Northworks · Northworks'],
            [
                'shopper_name' => 'Mobile POS party 2 · Imran Khan Northworks · Northworks',
                'loyalty_code' => 'Colombo Loyalty code 2',
                'visit_count' => 58,
                'last_visit_on' => '2026-12-26',
                'opted_in' => false,
                'window_end' => '2026-12-26 09:15:00'
            ]
        );
        MobilePosParty::query()->updateOrCreate(
            ['shopper_name' => 'Mobile POS party 3 · Sadia Rahman Northworks · Northworks'],
            [
                'shopper_name' => 'Mobile POS party 3 · Sadia Rahman Northworks · Northworks',
                'loyalty_code' => 'Colombo Loyalty code 3',
                'visit_count' => 63,
                'last_visit_on' => '2026-12-27',
                'opted_in' => true,
                'window_end' => '2026-12-27 10:15:00'
            ]
        );
        MobilePosParty::query()->updateOrCreate(
            ['shopper_name' => 'Mobile POS party 4 · Rahim Khan Northworks · Northworks'],
            [
                'shopper_name' => 'Mobile POS party 4 · Rahim Khan Northworks · Northworks',
                'loyalty_code' => 'Colombo Loyalty code 4',
                'visit_count' => 68,
                'last_visit_on' => '2026-12-01',
                'opted_in' => false,
                'window_end' => '2026-12-01 11:15:00'
            ]
        );
        MobilePosCash::query()->updateOrCreate(
            ['money_title' => 'Mobile POS cash 1 · Lamia Rahman Northworks · Northworks'],
            [
                'money_title' => 'Mobile POS cash 1 · Lamia Rahman Northworks · Northworks',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'paid_amount' => 1031.00,
                'money_state' => 'draft',
                'currency_code' => 'Colombo Currency 1'
            ]
        );
        MobilePosCash::query()->updateOrCreate(
            ['money_title' => 'Mobile POS cash 2 · Kabir Khan Northworks · Northworks'],
            [
                'money_title' => 'Mobile POS cash 2 · Kabir Khan Northworks · Northworks',
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'paid_amount' => 1055.00,
                'money_state' => 'sent',
                'currency_code' => 'Colombo Currency 2'
            ]
        );
        MobilePosCash::query()->updateOrCreate(
            ['money_title' => 'Mobile POS cash 3 · Nusrat Rahman Northworks · Northworks'],
            [
                'money_title' => 'Mobile POS cash 3 · Nusrat Rahman Northworks · Northworks',
                'issued_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'paid_amount' => 1079.00,
                'money_state' => 'partial',
                'currency_code' => 'Colombo Currency 3'
            ]
        );
        MobilePosCash::query()->updateOrCreate(
            ['money_title' => 'Mobile POS cash 4 · Tariq Khan Northworks · Northworks'],
            [
                'money_title' => 'Mobile POS cash 4 · Tariq Khan Northworks · Northworks',
                'issued_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'paid_amount' => 1103.00,
                'money_state' => 'paid',
                'currency_code' => 'Colombo Currency 4'
            ]
        );
        MobilePosCrew::query()->updateOrCreate(
            ['crew_name' => 'Mobile POS crew 1 · Amina Rahman Northworks · Northworks'],
            [
                'crew_name' => 'Mobile POS crew 1 · Amina Rahman Northworks · Northworks',
                'shift_name' => 'open',
                'phone_no' => 'Colombo Phone 1',
                'hired_on' => '2026-12-25',
                'station_name' => 'Amina Rahman Northworks',
                'emergency_name' => 'Amina Rahman Northworks'
            ]
        );
        MobilePosCrew::query()->updateOrCreate(
            ['crew_name' => 'Mobile POS crew 2 · Yusuf Khan Northworks · Northworks'],
            [
                'crew_name' => 'Mobile POS crew 2 · Yusuf Khan Northworks · Northworks',
                'shift_name' => 'mid',
                'phone_no' => 'Colombo Phone 2',
                'hired_on' => '2026-12-26',
                'station_name' => 'Yusuf Khan Northworks',
                'emergency_name' => 'Yusuf Khan Northworks'
            ]
        );
        MobilePosCrew::query()->updateOrCreate(
            ['crew_name' => 'Mobile POS crew 3 · Noor Rahman Northworks · Northworks'],
            [
                'crew_name' => 'Mobile POS crew 3 · Noor Rahman Northworks · Northworks',
                'shift_name' => 'close',
                'phone_no' => 'Colombo Phone 3',
                'hired_on' => '2026-12-27',
                'station_name' => 'Noor Rahman Northworks',
                'emergency_name' => 'Noor Rahman Northworks'
            ]
        );
        MobilePosCrew::query()->updateOrCreate(
            ['crew_name' => 'Mobile POS crew 4 · Farid Khan Northworks · Northworks'],
            [
                'crew_name' => 'Mobile POS crew 4 · Farid Khan Northworks · Northworks',
                'shift_name' => 'night',
                'phone_no' => 'Colombo Phone 4',
                'hired_on' => '2026-12-01',
                'station_name' => 'Farid Khan Northworks',
                'emergency_name' => 'Farid Khan Northworks'
            ]
        );
        MobilePosSupply::query()->updateOrCreate(
            ['supplier_name' => 'Mobile POS supply 1 · Hana Rahman Northworks · Northworks'],
            [
                'supplier_name' => 'Mobile POS supply 1 · Hana Rahman Northworks · Northworks',
                'sku_code' => 'Colombo Supplier SKU 1',
                'last_cost' => 1053.00,
                'contract_until' => '2026-12-25',
                'supply_note' => 'Mobile POS supply 1 · Hana Rahman Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1053.00 LKR. It belongs on the Suppliers · Mobile POS book and is not reused by another application.',
                'currency_code' => 'Colombo Currency 1'
            ]
        );
        MobilePosSupply::query()->updateOrCreate(
            ['supplier_name' => 'Mobile POS supply 2 · Imran Khan Northworks · Northworks'],
            [
                'supplier_name' => 'Mobile POS supply 2 · Imran Khan Northworks · Northworks',
                'sku_code' => 'Colombo Supplier SKU 2',
                'last_cost' => 1077.00,
                'contract_until' => '2026-12-26',
                'supply_note' => 'Mobile POS supply 2 · Imran Khan Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1077.00 LKR. It belongs on the Suppliers · Mobile POS book and is not reused by another application.',
                'currency_code' => 'Colombo Currency 2'
            ]
        );
        MobilePosSupply::query()->updateOrCreate(
            ['supplier_name' => 'Mobile POS supply 3 · Sadia Rahman Northworks · Northworks'],
            [
                'supplier_name' => 'Mobile POS supply 3 · Sadia Rahman Northworks · Northworks',
                'sku_code' => 'Colombo Supplier SKU 3',
                'last_cost' => 1101.00,
                'contract_until' => '2026-12-27',
                'supply_note' => 'Mobile POS supply 3 · Sadia Rahman Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1101.00 LKR. It belongs on the Suppliers · Mobile POS book and is not reused by another application.',
                'currency_code' => 'Colombo Currency 3'
            ]
        );
        MobilePosSupply::query()->updateOrCreate(
            ['supplier_name' => 'Mobile POS supply 4 · Rahim Khan Northworks · Northworks'],
            [
                'supplier_name' => 'Mobile POS supply 4 · Rahim Khan Northworks · Northworks',
                'sku_code' => 'Colombo Supplier SKU 4',
                'last_cost' => 1125.00,
                'contract_until' => '2026-12-01',
                'supply_note' => 'Mobile POS supply 4 · Rahim Khan Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1125.00 LKR. It belongs on the Suppliers · Mobile POS book and is not reused by another application.',
                'currency_code' => 'Colombo Currency 4'
            ]
        );
        MobilePosDiary::query()->updateOrCreate(
            ['entry_title' => 'Mobile POS diary 1 · Lamia Rahman Northworks · Northworks'],
            [
                'entry_title' => 'Mobile POS diary 1 · Lamia Rahman Northworks · Northworks',
                'happened_at' => '2026-12-25 08:15:00',
                'follow_up_on' => '2026-12-25',
                'public_flag' => true,
                'next_step' => 'Colombo Next step 1',
                'diary_note' => 'Mobile POS diary 1 · Lamia Rahman Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1064.00 LKR. It belongs on the Diary · Northworks book and is not reused by another application.'
            ]
        );
        MobilePosDiary::query()->updateOrCreate(
            ['entry_title' => 'Mobile POS diary 2 · Kabir Khan Northworks · Northworks'],
            [
                'entry_title' => 'Mobile POS diary 2 · Kabir Khan Northworks · Northworks',
                'happened_at' => '2026-12-26 09:15:00',
                'follow_up_on' => '2026-12-26',
                'public_flag' => false,
                'next_step' => 'Colombo Next step 2',
                'diary_note' => 'Mobile POS diary 2 · Kabir Khan Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1088.00 LKR. It belongs on the Diary · Northworks book and is not reused by another application.'
            ]
        );
        MobilePosDiary::query()->updateOrCreate(
            ['entry_title' => 'Mobile POS diary 3 · Nusrat Rahman Northworks · Northworks'],
            [
                'entry_title' => 'Mobile POS diary 3 · Nusrat Rahman Northworks · Northworks',
                'happened_at' => '2026-12-27 10:15:00',
                'follow_up_on' => '2026-12-27',
                'public_flag' => true,
                'next_step' => 'Colombo Next step 3',
                'diary_note' => 'Mobile POS diary 3 · Nusrat Rahman Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1112.00 LKR. It belongs on the Diary · Northworks book and is not reused by another application.'
            ]
        );
        MobilePosDiary::query()->updateOrCreate(
            ['entry_title' => 'Mobile POS diary 4 · Tariq Khan Northworks · Northworks'],
            [
                'entry_title' => 'Mobile POS diary 4 · Tariq Khan Northworks · Northworks',
                'happened_at' => '2026-12-01 11:15:00',
                'follow_up_on' => '2026-12-01',
                'public_flag' => false,
                'next_step' => 'Colombo Next step 4',
                'diary_note' => 'Mobile POS diary 4 · Tariq Khan Northworks · Northworks is a retail row for Northworks in Colombo, Sri Lanka. The amount on this row is 1136.00 LKR. It belongs on the Diary · Northworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'mobile-pos-open'],
            [
                'title' => 'How Northworks opens Mobile POS',
                'excerpt' => 'Northworks keeps Mobile POS on one screen so a retail team in Colombo can see jobs, stock, and cash together.',
                'body' => 'Northworks in Colombo runs Mobile POS from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'mobile-pos-monday'],
            [
                'title' => 'Mobile POS Monday checklist',
                'category' => 'retail',
                'body' => 'Open Mobile POS, then Money · Northworks, then Diary · Northworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
