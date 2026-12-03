<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerTransportRecord;
use App\Models\SupplierManagerTransportParty;
use App\Models\SupplierManagerTransportCash;
use App\Models\SupplierManagerTransportCrew;
use App\Models\SupplierManagerTransportSupply;
use App\Models\SupplierManagerTransportDiary;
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
                'name' => 'Pioneerline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000470',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-transport.test'],
            [
                'name' => 'Mateo Cunha Pioneerline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000004701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-transport.test'],
            [
                'name' => 'Sofia Duarte Pioneerline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000004702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerline',
            'legal_name' => 'Pioneerline Supplier Manager Transport',
            'tagline' => 'Supplier Manager Transport in Medellin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '570 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000470',
            'company_email' => 'hello@supplier-manager-transport.test',
            'whatsapp' => '5700000470',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'PION-0470',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Supplier Manager Transport record 1 · Mateo Cunha Pioneerline · Pioneerline'],
            [
                'unit_code' => 'Supplier Manager Transport record 1 · Mateo Cunha Pioneerline · Pioneerline',
                'plate_no' => 'Medellin Plate 1',
                'delivered' => true,
                'reference_code' => 'Medellin Reference 1',
                'tax_amount' => 4170.00,
                'source_name' => 'Mateo Cunha Pioneerline'
            ]
        );
        SupplierManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Supplier Manager Transport record 2 · Sofia Duarte Pioneerline · Pioneerline'],
            [
                'unit_code' => 'Supplier Manager Transport record 2 · Sofia Duarte Pioneerline · Pioneerline',
                'plate_no' => 'Medellin Plate 2',
                'delivered' => false,
                'reference_code' => 'Medellin Reference 2',
                'tax_amount' => 4194.00,
                'source_name' => 'Sofia Duarte Pioneerline'
            ]
        );
        SupplierManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Supplier Manager Transport record 3 · Camila Cunha Pioneerline · Pioneerline'],
            [
                'unit_code' => 'Supplier Manager Transport record 3 · Camila Cunha Pioneerline · Pioneerline',
                'plate_no' => 'Medellin Plate 3',
                'delivered' => true,
                'reference_code' => 'Medellin Reference 3',
                'tax_amount' => 4218.00,
                'source_name' => 'Camila Cunha Pioneerline'
            ]
        );
        SupplierManagerTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Supplier Manager Transport record 4 · Andre Duarte Pioneerline · Pioneerline'],
            [
                'unit_code' => 'Supplier Manager Transport record 4 · Andre Duarte Pioneerline · Pioneerline',
                'plate_no' => 'Medellin Plate 4',
                'delivered' => false,
                'reference_code' => 'Medellin Reference 4',
                'tax_amount' => 4242.00,
                'source_name' => 'Andre Duarte Pioneerline'
            ]
        );
        SupplierManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Transport party 1 · Lucia Cunha Pioneerline · Pioneerline'],
            [
                'account_name' => 'Supplier Manager Transport party 1 · Lucia Cunha Pioneerline · Pioneerline',
                'contact_name' => 'Lucia Cunha Pioneerline',
                'credit_ok' => true,
                'owner_name' => 'Lucia Cunha Pioneerline',
                'window_start' => '2026-12-12 08:15:00',
                'window_end' => '2026-12-12 08:15:00'
            ]
        );
        SupplierManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Transport party 2 · Diego Duarte Pioneerline · Pioneerline'],
            [
                'account_name' => 'Supplier Manager Transport party 2 · Diego Duarte Pioneerline · Pioneerline',
                'contact_name' => 'Diego Duarte Pioneerline',
                'credit_ok' => false,
                'owner_name' => 'Diego Duarte Pioneerline',
                'window_start' => '2026-12-13 09:15:00',
                'window_end' => '2026-12-13 09:15:00'
            ]
        );
        SupplierManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Transport party 3 · Valentina Cunha Pioneerline · Pioneerline'],
            [
                'account_name' => 'Supplier Manager Transport party 3 · Valentina Cunha Pioneerline · Pioneerline',
                'contact_name' => 'Valentina Cunha Pioneerline',
                'credit_ok' => true,
                'owner_name' => 'Valentina Cunha Pioneerline',
                'window_start' => '2026-12-14 10:15:00',
                'window_end' => '2026-12-14 10:15:00'
            ]
        );
        SupplierManagerTransportParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Transport party 4 · Noah Duarte Pioneerline · Pioneerline'],
            [
                'account_name' => 'Supplier Manager Transport party 4 · Noah Duarte Pioneerline · Pioneerline',
                'contact_name' => 'Noah Duarte Pioneerline',
                'credit_ok' => false,
                'owner_name' => 'Noah Duarte Pioneerline',
                'window_start' => '2026-12-15 11:15:00',
                'window_end' => '2026-12-15 11:15:00'
            ]
        );
        SupplierManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Transport cash 1 · Isabella Cunha Pioneerline · Pioneerline'],
            [
                'money_title' => 'Supplier Manager Transport cash 1 · Isabella Cunha Pioneerline · Pioneerline',
                'payer_name' => 'Isabella Cunha Pioneerline',
                'issued_on' => '2026-12-12',
                'method_name' => 'cash',
                'late_fee' => 4192.00,
                'approved_flag' => true
            ]
        );
        SupplierManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Transport cash 2 · Leo Duarte Pioneerline · Pioneerline'],
            [
                'money_title' => 'Supplier Manager Transport cash 2 · Leo Duarte Pioneerline · Pioneerline',
                'payer_name' => 'Leo Duarte Pioneerline',
                'issued_on' => '2026-12-13',
                'method_name' => 'card',
                'late_fee' => 4216.00,
                'approved_flag' => false
            ]
        );
        SupplierManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Transport cash 3 · Maya Cunha Pioneerline · Pioneerline'],
            [
                'money_title' => 'Supplier Manager Transport cash 3 · Maya Cunha Pioneerline · Pioneerline',
                'payer_name' => 'Maya Cunha Pioneerline',
                'issued_on' => '2026-12-14',
                'method_name' => 'transfer',
                'late_fee' => 4240.00,
                'approved_flag' => true
            ]
        );
        SupplierManagerTransportCash::query()->updateOrCreate(
            ['money_title' => 'Supplier Manager Transport cash 4 · Owen Duarte Pioneerline · Pioneerline'],
            [
                'money_title' => 'Supplier Manager Transport cash 4 · Owen Duarte Pioneerline · Pioneerline',
                'payer_name' => 'Owen Duarte Pioneerline',
                'issued_on' => '2026-12-15',
                'method_name' => 'credit',
                'late_fee' => 4264.00,
                'approved_flag' => false
            ]
        );
        SupplierManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Transport crew 1 · Mateo Cunha Pioneerline · Pioneerline'],
            [
                'crew_name' => 'Supplier Manager Transport crew 1 · Mateo Cunha Pioneerline · Pioneerline',
                'role_title' => 'Medellin Role title 1',
                'hourly_rate' => 4203.00,
                'hired_on' => '2026-12-12',
                'station_name' => 'Mateo Cunha Pioneerline',
                'skill_name' => 'Mateo Cunha Pioneerline'
            ]
        );
        SupplierManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Transport crew 2 · Sofia Duarte Pioneerline · Pioneerline'],
            [
                'crew_name' => 'Supplier Manager Transport crew 2 · Sofia Duarte Pioneerline · Pioneerline',
                'role_title' => 'Medellin Role title 2',
                'hourly_rate' => 4227.00,
                'hired_on' => '2026-12-13',
                'station_name' => 'Sofia Duarte Pioneerline',
                'skill_name' => 'Sofia Duarte Pioneerline'
            ]
        );
        SupplierManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Transport crew 3 · Camila Cunha Pioneerline · Pioneerline'],
            [
                'crew_name' => 'Supplier Manager Transport crew 3 · Camila Cunha Pioneerline · Pioneerline',
                'role_title' => 'Medellin Role title 3',
                'hourly_rate' => 4251.00,
                'hired_on' => '2026-12-14',
                'station_name' => 'Camila Cunha Pioneerline',
                'skill_name' => 'Camila Cunha Pioneerline'
            ]
        );
        SupplierManagerTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Supplier Manager Transport crew 4 · Andre Duarte Pioneerline · Pioneerline'],
            [
                'crew_name' => 'Supplier Manager Transport crew 4 · Andre Duarte Pioneerline · Pioneerline',
                'role_title' => 'Medellin Role title 4',
                'hourly_rate' => 4275.00,
                'hired_on' => '2026-12-15',
                'station_name' => 'Andre Duarte Pioneerline',
                'skill_name' => 'Andre Duarte Pioneerline'
            ]
        );
        SupplierManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Transport supply 1 · Lucia Cunha Pioneerline · Pioneerline'],
            [
                'supplier_name' => 'Supplier Manager Transport supply 1 · Lucia Cunha Pioneerline · Pioneerline',
                'item_name' => 'Lucia Cunha Pioneerline',
                'pack_qty' => 22,
                'contract_until' => '2026-12-12',
                'quality_ok' => true,
                'currency_code' => 'Medellin Currency 1'
            ]
        );
        SupplierManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Transport supply 2 · Diego Duarte Pioneerline · Pioneerline'],
            [
                'supplier_name' => 'Supplier Manager Transport supply 2 · Diego Duarte Pioneerline · Pioneerline',
                'item_name' => 'Diego Duarte Pioneerline',
                'pack_qty' => 27,
                'contract_until' => '2026-12-13',
                'quality_ok' => false,
                'currency_code' => 'Medellin Currency 2'
            ]
        );
        SupplierManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Transport supply 3 · Valentina Cunha Pioneerline · Pioneerline'],
            [
                'supplier_name' => 'Supplier Manager Transport supply 3 · Valentina Cunha Pioneerline · Pioneerline',
                'item_name' => 'Valentina Cunha Pioneerline',
                'pack_qty' => 32,
                'contract_until' => '2026-12-14',
                'quality_ok' => true,
                'currency_code' => 'Medellin Currency 3'
            ]
        );
        SupplierManagerTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Supplier Manager Transport supply 4 · Noah Duarte Pioneerline · Pioneerline'],
            [
                'supplier_name' => 'Supplier Manager Transport supply 4 · Noah Duarte Pioneerline · Pioneerline',
                'item_name' => 'Noah Duarte Pioneerline',
                'pack_qty' => 37,
                'contract_until' => '2026-12-15',
                'quality_ok' => false,
                'currency_code' => 'Medellin Currency 4'
            ]
        );
        SupplierManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Transport diary 1 · Isabella Cunha Pioneerline · Pioneerline'],
            [
                'entry_title' => 'Supplier Manager Transport diary 1 · Isabella Cunha Pioneerline · Pioneerline',
                'happened_on' => '2026-12-12',
                'location_name' => 'Isabella Cunha Pioneerline',
                'severity' => 'info',
                'witness_name' => 'Isabella Cunha Pioneerline',
                'diary_note' => 'Supplier Manager Transport diary 1 · Isabella Cunha Pioneerline · Pioneerline is a transport row for Pioneerline in Medellin, Colombia. The amount on this row is 4225.00 COP. It belongs on the Diary · Pioneerline book and is not reused by another application.'
            ]
        );
        SupplierManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Transport diary 2 · Leo Duarte Pioneerline · Pioneerline'],
            [
                'entry_title' => 'Supplier Manager Transport diary 2 · Leo Duarte Pioneerline · Pioneerline',
                'happened_on' => '2026-12-13',
                'location_name' => 'Leo Duarte Pioneerline',
                'severity' => 'watch',
                'witness_name' => 'Leo Duarte Pioneerline',
                'diary_note' => 'Supplier Manager Transport diary 2 · Leo Duarte Pioneerline · Pioneerline is a transport row for Pioneerline in Medellin, Colombia. The amount on this row is 4249.00 COP. It belongs on the Diary · Pioneerline book and is not reused by another application.'
            ]
        );
        SupplierManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Transport diary 3 · Maya Cunha Pioneerline · Pioneerline'],
            [
                'entry_title' => 'Supplier Manager Transport diary 3 · Maya Cunha Pioneerline · Pioneerline',
                'happened_on' => '2026-12-14',
                'location_name' => 'Maya Cunha Pioneerline',
                'severity' => 'act',
                'witness_name' => 'Maya Cunha Pioneerline',
                'diary_note' => 'Supplier Manager Transport diary 3 · Maya Cunha Pioneerline · Pioneerline is a transport row for Pioneerline in Medellin, Colombia. The amount on this row is 4273.00 COP. It belongs on the Diary · Pioneerline book and is not reused by another application.'
            ]
        );
        SupplierManagerTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Supplier Manager Transport diary 4 · Owen Duarte Pioneerline · Pioneerline'],
            [
                'entry_title' => 'Supplier Manager Transport diary 4 · Owen Duarte Pioneerline · Pioneerline',
                'happened_on' => '2026-12-15',
                'location_name' => 'Owen Duarte Pioneerline',
                'severity' => 'stop',
                'witness_name' => 'Owen Duarte Pioneerline',
                'diary_note' => 'Supplier Manager Transport diary 4 · Owen Duarte Pioneerline · Pioneerline is a transport row for Pioneerline in Medellin, Colombia. The amount on this row is 4297.00 COP. It belongs on the Diary · Pioneerline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-transport-open'],
            [
                'title' => 'How Pioneerline opens Supplier Manager Transport',
                'excerpt' => 'Medellin is where Pioneerline put Supplier Manager Transport. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Pioneerline in Medellin runs Supplier Manager Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-transport-monday'],
            [
                'title' => 'Supplier Manager Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Supplier Manager Transport, then Money · Pioneerline, then Diary · Pioneerline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
