<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AssemblyLineTrackerRecord;
use App\Models\AssemblyLineTrackerParty;
use App\Models\AssemblyLineTrackerCash;
use App\Models\AssemblyLineTrackerCrew;
use App\Models\AssemblyLineTrackerSupply;
use App\Models\AssemblyLineTrackerDiary;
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
                'name' => 'Harborforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000202',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@assembly-line-tracker.test'],
            [
                'name' => 'Elena Novak Harborforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000002021',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@assembly-line-tracker.test'],
            [
                'name' => 'Jonas Vogel Harborforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000002022',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborforge',
            'legal_name' => 'Harborforge Assembly Line Tracker',
            'tagline' => 'Assembly Line Tracker in Lisbon',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '302 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000202',
            'company_email' => 'hello@assembly-line-tracker.test',
            'whatsapp' => '35100000202',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'HARB-0202',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AssemblyLineTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Assembly Line Tracker record 1 · Elena Novak Harborforge · Harborforge'],
            [
                'work_order_no' => 'Assembly Line Tracker record 1 · Elena Novak Harborforge · Harborforge',
                'batch_code' => 'Lisbon Batch 1',
                'qty_good' => 24,
                'owner_name' => 'Elena Novak Harborforge',
                'location_name' => 'Elena Novak Harborforge',
                'quantity_count' => 24
            ]
        );
        AssemblyLineTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Assembly Line Tracker record 2 · Jonas Vogel Harborforge · Harborforge'],
            [
                'work_order_no' => 'Assembly Line Tracker record 2 · Jonas Vogel Harborforge · Harborforge',
                'batch_code' => 'Lisbon Batch 2',
                'qty_good' => 29,
                'owner_name' => 'Jonas Vogel Harborforge',
                'location_name' => 'Jonas Vogel Harborforge',
                'quantity_count' => 29
            ]
        );
        AssemblyLineTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Assembly Line Tracker record 3 · Ines Novak Harborforge · Harborforge'],
            [
                'work_order_no' => 'Assembly Line Tracker record 3 · Ines Novak Harborforge · Harborforge',
                'batch_code' => 'Lisbon Batch 3',
                'qty_good' => 34,
                'owner_name' => 'Ines Novak Harborforge',
                'location_name' => 'Ines Novak Harborforge',
                'quantity_count' => 34
            ]
        );
        AssemblyLineTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Assembly Line Tracker record 4 · Hugo Vogel Harborforge · Harborforge'],
            [
                'work_order_no' => 'Assembly Line Tracker record 4 · Hugo Vogel Harborforge · Harborforge',
                'batch_code' => 'Lisbon Batch 4',
                'qty_good' => 39,
                'owner_name' => 'Hugo Vogel Harborforge',
                'location_name' => 'Hugo Vogel Harborforge',
                'quantity_count' => 39
            ]
        );
        AssemblyLineTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Assembly Line Tracker party 1 · Greta Novak Harborforge · Harborforge'],
            [
                'account_name' => 'Assembly Line Tracker party 1 · Greta Novak Harborforge · Harborforge',
                'contact_name' => 'Greta Novak Harborforge',
                'city_name' => 'Greta Novak Harborforge',
                'opened_on' => '2026-12-14',
                'channel_name' => 'Greta Novak Harborforge',
                'external_ref' => 'Lisbon External reference 1'
            ]
        );
        AssemblyLineTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Assembly Line Tracker party 2 · Luca Vogel Harborforge · Harborforge'],
            [
                'account_name' => 'Assembly Line Tracker party 2 · Luca Vogel Harborforge · Harborforge',
                'contact_name' => 'Luca Vogel Harborforge',
                'city_name' => 'Luca Vogel Harborforge',
                'opened_on' => '2026-12-15',
                'channel_name' => 'Luca Vogel Harborforge',
                'external_ref' => 'Lisbon External reference 2'
            ]
        );
        AssemblyLineTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Assembly Line Tracker party 3 · Freya Novak Harborforge · Harborforge'],
            [
                'account_name' => 'Assembly Line Tracker party 3 · Freya Novak Harborforge · Harborforge',
                'contact_name' => 'Freya Novak Harborforge',
                'city_name' => 'Freya Novak Harborforge',
                'opened_on' => '2026-12-16',
                'channel_name' => 'Freya Novak Harborforge',
                'external_ref' => 'Lisbon External reference 3'
            ]
        );
        AssemblyLineTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Assembly Line Tracker party 4 · Mateo Vogel Harborforge · Harborforge'],
            [
                'account_name' => 'Assembly Line Tracker party 4 · Mateo Vogel Harborforge · Harborforge',
                'contact_name' => 'Mateo Vogel Harborforge',
                'city_name' => 'Mateo Vogel Harborforge',
                'opened_on' => '2026-12-17',
                'channel_name' => 'Mateo Vogel Harborforge',
                'external_ref' => 'Lisbon External reference 4'
            ]
        );
        AssemblyLineTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Assembly Line Tracker cash 1 · Clara Novak Harborforge · Harborforge'],
            [
                'payer_name' => 'Assembly Line Tracker cash 1 · Clara Novak Harborforge · Harborforge',
                'issued_on' => '2026-12-14',
                'money_state' => 'draft',
                'currency_code' => 'Lisbon Currency 1',
                'late_fee' => 3900.00,
                'approved_flag' => true
            ]
        );
        AssemblyLineTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Assembly Line Tracker cash 2 · Soren Vogel Harborforge · Harborforge'],
            [
                'payer_name' => 'Assembly Line Tracker cash 2 · Soren Vogel Harborforge · Harborforge',
                'issued_on' => '2026-12-15',
                'money_state' => 'sent',
                'currency_code' => 'Lisbon Currency 2',
                'late_fee' => 3924.00,
                'approved_flag' => false
            ]
        );
        AssemblyLineTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Assembly Line Tracker cash 3 · Petra Novak Harborforge · Harborforge'],
            [
                'payer_name' => 'Assembly Line Tracker cash 3 · Petra Novak Harborforge · Harborforge',
                'issued_on' => '2026-12-16',
                'money_state' => 'partial',
                'currency_code' => 'Lisbon Currency 3',
                'late_fee' => 3948.00,
                'approved_flag' => true
            ]
        );
        AssemblyLineTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Assembly Line Tracker cash 4 · Nolan Vogel Harborforge · Harborforge'],
            [
                'payer_name' => 'Assembly Line Tracker cash 4 · Nolan Vogel Harborforge · Harborforge',
                'issued_on' => '2026-12-17',
                'money_state' => 'paid',
                'currency_code' => 'Lisbon Currency 4',
                'late_fee' => 3972.00,
                'approved_flag' => false
            ]
        );
        AssemblyLineTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Assembly Line Tracker crew 1 · Elena Novak Harborforge · Harborforge'],
            [
                'role_title' => 'Assembly Line Tracker crew 1 · Elena Novak Harborforge · Harborforge',
                'hourly_rate' => 3911.00,
                'phone_no' => 'Lisbon Phone 1',
                'active_crew' => true,
                'skill_name' => 'Elena Novak Harborforge',
                'emergency_name' => 'Elena Novak Harborforge'
            ]
        );
        AssemblyLineTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Assembly Line Tracker crew 2 · Jonas Vogel Harborforge · Harborforge'],
            [
                'role_title' => 'Assembly Line Tracker crew 2 · Jonas Vogel Harborforge · Harborforge',
                'hourly_rate' => 3935.00,
                'phone_no' => 'Lisbon Phone 2',
                'active_crew' => false,
                'skill_name' => 'Jonas Vogel Harborforge',
                'emergency_name' => 'Jonas Vogel Harborforge'
            ]
        );
        AssemblyLineTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Assembly Line Tracker crew 3 · Ines Novak Harborforge · Harborforge'],
            [
                'role_title' => 'Assembly Line Tracker crew 3 · Ines Novak Harborforge · Harborforge',
                'hourly_rate' => 3959.00,
                'phone_no' => 'Lisbon Phone 3',
                'active_crew' => true,
                'skill_name' => 'Ines Novak Harborforge',
                'emergency_name' => 'Ines Novak Harborforge'
            ]
        );
        AssemblyLineTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Assembly Line Tracker crew 4 · Hugo Vogel Harborforge · Harborforge'],
            [
                'role_title' => 'Assembly Line Tracker crew 4 · Hugo Vogel Harborforge · Harborforge',
                'hourly_rate' => 3983.00,
                'phone_no' => 'Lisbon Phone 4',
                'active_crew' => false,
                'skill_name' => 'Hugo Vogel Harborforge',
                'emergency_name' => 'Hugo Vogel Harborforge'
            ]
        );
        AssemblyLineTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Assembly Line Tracker supply 1 · Greta Novak Harborforge · Harborforge'],
            [
                'item_name' => 'Assembly Line Tracker supply 1 · Greta Novak Harborforge · Harborforge',
                'pack_qty' => 24,
                'lead_days' => 24,
                'preferred' => true,
                'warehouse_name' => 'Greta Novak Harborforge',
                'supply_note' => 'Assembly Line Tracker supply 1 · Greta Novak Harborforge · Harborforge is a manufacturing row for Harborforge in Lisbon, Portugal. The amount on this row is 3922.00 EUR. It belongs on the Suppliers · Assembly Line Tracker book and is not reused by another application.'
            ]
        );
        AssemblyLineTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Assembly Line Tracker supply 2 · Luca Vogel Harborforge · Harborforge'],
            [
                'item_name' => 'Assembly Line Tracker supply 2 · Luca Vogel Harborforge · Harborforge',
                'pack_qty' => 29,
                'lead_days' => 29,
                'preferred' => false,
                'warehouse_name' => 'Luca Vogel Harborforge',
                'supply_note' => 'Assembly Line Tracker supply 2 · Luca Vogel Harborforge · Harborforge is a manufacturing row for Harborforge in Lisbon, Portugal. The amount on this row is 3946.00 EUR. It belongs on the Suppliers · Assembly Line Tracker book and is not reused by another application.'
            ]
        );
        AssemblyLineTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Assembly Line Tracker supply 3 · Freya Novak Harborforge · Harborforge'],
            [
                'item_name' => 'Assembly Line Tracker supply 3 · Freya Novak Harborforge · Harborforge',
                'pack_qty' => 34,
                'lead_days' => 34,
                'preferred' => true,
                'warehouse_name' => 'Freya Novak Harborforge',
                'supply_note' => 'Assembly Line Tracker supply 3 · Freya Novak Harborforge · Harborforge is a manufacturing row for Harborforge in Lisbon, Portugal. The amount on this row is 3970.00 EUR. It belongs on the Suppliers · Assembly Line Tracker book and is not reused by another application.'
            ]
        );
        AssemblyLineTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Assembly Line Tracker supply 4 · Mateo Vogel Harborforge · Harborforge'],
            [
                'item_name' => 'Assembly Line Tracker supply 4 · Mateo Vogel Harborforge · Harborforge',
                'pack_qty' => 39,
                'lead_days' => 39,
                'preferred' => false,
                'warehouse_name' => 'Mateo Vogel Harborforge',
                'supply_note' => 'Assembly Line Tracker supply 4 · Mateo Vogel Harborforge · Harborforge is a manufacturing row for Harborforge in Lisbon, Portugal. The amount on this row is 3994.00 EUR. It belongs on the Suppliers · Assembly Line Tracker book and is not reused by another application.'
            ]
        );
        AssemblyLineTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Assembly Line Tracker diary 1 · Clara Novak Harborforge · Harborforge'],
            [
                'owner_name' => 'Assembly Line Tracker diary 1 · Clara Novak Harborforge · Harborforge',
                'closed_flag' => true,
                'attachment_ref' => 'Lisbon File reference 1',
                'cost_impact' => 3933.00,
                'next_step' => 'Lisbon Next step 1',
                'happened_on' => '2026-12-14'
            ]
        );
        AssemblyLineTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Assembly Line Tracker diary 2 · Soren Vogel Harborforge · Harborforge'],
            [
                'owner_name' => 'Assembly Line Tracker diary 2 · Soren Vogel Harborforge · Harborforge',
                'closed_flag' => false,
                'attachment_ref' => 'Lisbon File reference 2',
                'cost_impact' => 3957.00,
                'next_step' => 'Lisbon Next step 2',
                'happened_on' => '2026-12-15'
            ]
        );
        AssemblyLineTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Assembly Line Tracker diary 3 · Petra Novak Harborforge · Harborforge'],
            [
                'owner_name' => 'Assembly Line Tracker diary 3 · Petra Novak Harborforge · Harborforge',
                'closed_flag' => true,
                'attachment_ref' => 'Lisbon File reference 3',
                'cost_impact' => 3981.00,
                'next_step' => 'Lisbon Next step 3',
                'happened_on' => '2026-12-16'
            ]
        );
        AssemblyLineTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Assembly Line Tracker diary 4 · Nolan Vogel Harborforge · Harborforge'],
            [
                'owner_name' => 'Assembly Line Tracker diary 4 · Nolan Vogel Harborforge · Harborforge',
                'closed_flag' => false,
                'attachment_ref' => 'Lisbon File reference 4',
                'cost_impact' => 4005.00,
                'next_step' => 'Lisbon Next step 4',
                'happened_on' => '2026-12-17'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'assembly-line-tracker-open'],
            [
                'title' => 'How Harborforge opens Assembly Line Tracker',
                'excerpt' => 'In Lisbon, Harborforge runs Assembly Line Tracker as the daily book of the plant, from the first quote to the paid invoice.',
                'body' => 'Harborforge in Lisbon runs Assembly Line Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'assembly-line-tracker-monday'],
            [
                'title' => 'Assembly Line Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Assembly Line Tracker, then Money · Harborforge, then Diary · Harborforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
