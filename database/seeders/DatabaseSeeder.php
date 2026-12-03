<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmReportRecord;
use App\Models\FarmReportParty;
use App\Models\FarmReportCash;
use App\Models\FarmReportCrew;
use App\Models\FarmReportSupply;
use App\Models\FarmReportDiary;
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
                'name' => 'Primepost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000517',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-report.test'],
            [
                'name' => 'Mateo Almeida Primepost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000005171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-report.test'],
            [
                'name' => 'Sofia Costa Primepost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000005172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primepost',
            'legal_name' => 'Primepost Farm Report',
            'tagline' => 'Farm Report in Buenos Aires',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '617 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000517',
            'company_email' => 'hello@farm-report.test',
            'whatsapp' => '5400000517',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'PRIM-0517',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmReportRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Report record 1 · Mateo Almeida Primepost · Primepost'],
            [
                'field_code' => 'Farm Report record 1 · Mateo Almeida Primepost · Primepost',
                'crop_name' => 'Mateo Almeida Primepost',
                'irrigated' => true,
                'money_amount' => 263.00,
                'tax_amount' => 263.00,
                'balance_due' => 263.00
            ]
        );
        FarmReportRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Report record 2 · Sofia Costa Primepost · Primepost'],
            [
                'field_code' => 'Farm Report record 2 · Sofia Costa Primepost · Primepost',
                'crop_name' => 'Sofia Costa Primepost',
                'irrigated' => false,
                'money_amount' => 287.00,
                'tax_amount' => 287.00,
                'balance_due' => 287.00
            ]
        );
        FarmReportRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Report record 3 · Camila Almeida Primepost · Primepost'],
            [
                'field_code' => 'Farm Report record 3 · Camila Almeida Primepost · Primepost',
                'crop_name' => 'Camila Almeida Primepost',
                'irrigated' => true,
                'money_amount' => 311.00,
                'tax_amount' => 311.00,
                'balance_due' => 311.00
            ]
        );
        FarmReportRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Report record 4 · Andre Costa Primepost · Primepost'],
            [
                'field_code' => 'Farm Report record 4 · Andre Costa Primepost · Primepost',
                'crop_name' => 'Andre Costa Primepost',
                'irrigated' => false,
                'money_amount' => 335.00,
                'tax_amount' => 335.00,
                'balance_due' => 335.00
            ]
        );
        FarmReportParty::query()->updateOrCreate(
            ['account_name' => 'Farm Report party 1 · Lucia Almeida Primepost · Primepost'],
            [
                'account_name' => 'Farm Report party 1 · Lucia Almeida Primepost · Primepost',
                'contact_name' => 'Lucia Almeida Primepost',
                'credit_ok' => true,
                'window_end' => '2026-12-05 08:15:00',
                'condition_note' => 'Farm Report party 1 · Lucia Almeida Primepost · Primepost is a agriculture row for Primepost in Buenos Aires, Argentina. The amount on this row is 274.00 ARS. It belongs on the Accounts · Farm Report book and is not reused by another application.',
                'renewal_on' => '2026-12-05'
            ]
        );
        FarmReportParty::query()->updateOrCreate(
            ['account_name' => 'Farm Report party 2 · Diego Costa Primepost · Primepost'],
            [
                'account_name' => 'Farm Report party 2 · Diego Costa Primepost · Primepost',
                'contact_name' => 'Diego Costa Primepost',
                'credit_ok' => false,
                'window_end' => '2026-12-06 09:15:00',
                'condition_note' => 'Farm Report party 2 · Diego Costa Primepost · Primepost is a agriculture row for Primepost in Buenos Aires, Argentina. The amount on this row is 298.00 ARS. It belongs on the Accounts · Farm Report book and is not reused by another application.',
                'renewal_on' => '2026-12-06'
            ]
        );
        FarmReportParty::query()->updateOrCreate(
            ['account_name' => 'Farm Report party 3 · Valentina Almeida Primepost · Primepost'],
            [
                'account_name' => 'Farm Report party 3 · Valentina Almeida Primepost · Primepost',
                'contact_name' => 'Valentina Almeida Primepost',
                'credit_ok' => true,
                'window_end' => '2026-12-07 10:15:00',
                'condition_note' => 'Farm Report party 3 · Valentina Almeida Primepost · Primepost is a agriculture row for Primepost in Buenos Aires, Argentina. The amount on this row is 322.00 ARS. It belongs on the Accounts · Farm Report book and is not reused by another application.',
                'renewal_on' => '2026-12-07'
            ]
        );
        FarmReportParty::query()->updateOrCreate(
            ['account_name' => 'Farm Report party 4 · Noah Costa Primepost · Primepost'],
            [
                'account_name' => 'Farm Report party 4 · Noah Costa Primepost · Primepost',
                'contact_name' => 'Noah Costa Primepost',
                'credit_ok' => false,
                'window_end' => '2026-12-08 11:15:00',
                'condition_note' => 'Farm Report party 4 · Noah Costa Primepost · Primepost is a agriculture row for Primepost in Buenos Aires, Argentina. The amount on this row is 346.00 ARS. It belongs on the Accounts · Farm Report book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        FarmReportCash::query()->updateOrCreate(
            ['money_title' => 'Farm Report cash 1 · Isabella Almeida Primepost · Primepost'],
            [
                'money_title' => 'Farm Report cash 1 · Isabella Almeida Primepost · Primepost',
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'net_amount' => 285.00,
                'method_name' => 'cash',
                'approved_flag' => true
            ]
        );
        FarmReportCash::query()->updateOrCreate(
            ['money_title' => 'Farm Report cash 2 · Leo Costa Primepost · Primepost'],
            [
                'money_title' => 'Farm Report cash 2 · Leo Costa Primepost · Primepost',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'net_amount' => 309.00,
                'method_name' => 'card',
                'approved_flag' => false
            ]
        );
        FarmReportCash::query()->updateOrCreate(
            ['money_title' => 'Farm Report cash 3 · Maya Almeida Primepost · Primepost'],
            [
                'money_title' => 'Farm Report cash 3 · Maya Almeida Primepost · Primepost',
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'net_amount' => 333.00,
                'method_name' => 'transfer',
                'approved_flag' => true
            ]
        );
        FarmReportCash::query()->updateOrCreate(
            ['money_title' => 'Farm Report cash 4 · Owen Costa Primepost · Primepost'],
            [
                'money_title' => 'Farm Report cash 4 · Owen Costa Primepost · Primepost',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'net_amount' => 357.00,
                'method_name' => 'credit',
                'approved_flag' => false
            ]
        );
        FarmReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Report crew 1 · Mateo Almeida Primepost · Primepost'],
            [
                'crew_name' => 'Farm Report crew 1 · Mateo Almeida Primepost · Primepost',
                'shift_name' => 'open',
                'hourly_rate' => 296.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Almeida Primepost'
            ]
        );
        FarmReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Report crew 2 · Sofia Costa Primepost · Primepost'],
            [
                'crew_name' => 'Farm Report crew 2 · Sofia Costa Primepost · Primepost',
                'shift_name' => 'mid',
                'hourly_rate' => 320.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Costa Primepost'
            ]
        );
        FarmReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Report crew 3 · Camila Almeida Primepost · Primepost'],
            [
                'crew_name' => 'Farm Report crew 3 · Camila Almeida Primepost · Primepost',
                'shift_name' => 'close',
                'hourly_rate' => 344.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'emergency_name' => 'Camila Almeida Primepost'
            ]
        );
        FarmReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Report crew 4 · Andre Costa Primepost · Primepost'],
            [
                'crew_name' => 'Farm Report crew 4 · Andre Costa Primepost · Primepost',
                'shift_name' => 'night',
                'hourly_rate' => 368.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'emergency_name' => 'Andre Costa Primepost'
            ]
        );
        FarmReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Report supply 1 · Lucia Almeida Primepost · Primepost'],
            [
                'supplier_name' => 'Farm Report supply 1 · Lucia Almeida Primepost · Primepost',
                'sku_code' => 'Buenos Aires Supplier SKU 1',
                'last_cost' => 307.00,
                'next_delivery' => '2026-12-05',
                'contract_until' => '2026-12-05',
                'warehouse_name' => 'Lucia Almeida Primepost'
            ]
        );
        FarmReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Report supply 2 · Diego Costa Primepost · Primepost'],
            [
                'supplier_name' => 'Farm Report supply 2 · Diego Costa Primepost · Primepost',
                'sku_code' => 'Buenos Aires Supplier SKU 2',
                'last_cost' => 331.00,
                'next_delivery' => '2026-12-06',
                'contract_until' => '2026-12-06',
                'warehouse_name' => 'Diego Costa Primepost'
            ]
        );
        FarmReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Report supply 3 · Valentina Almeida Primepost · Primepost'],
            [
                'supplier_name' => 'Farm Report supply 3 · Valentina Almeida Primepost · Primepost',
                'sku_code' => 'Buenos Aires Supplier SKU 3',
                'last_cost' => 355.00,
                'next_delivery' => '2026-12-07',
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Valentina Almeida Primepost'
            ]
        );
        FarmReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Report supply 4 · Noah Costa Primepost · Primepost'],
            [
                'supplier_name' => 'Farm Report supply 4 · Noah Costa Primepost · Primepost',
                'sku_code' => 'Buenos Aires Supplier SKU 4',
                'last_cost' => 379.00,
                'next_delivery' => '2026-12-08',
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Noah Costa Primepost'
            ]
        );
        FarmReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Report diary 1 · Isabella Almeida Primepost · Primepost'],
            [
                'entry_title' => 'Farm Report diary 1 · Isabella Almeida Primepost · Primepost',
                'happened_at' => '2026-12-05 08:15:00',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Buenos Aires Next step 1'
            ]
        );
        FarmReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Report diary 2 · Leo Costa Primepost · Primepost'],
            [
                'entry_title' => 'Farm Report diary 2 · Leo Costa Primepost · Primepost',
                'happened_at' => '2026-12-06 09:15:00',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Buenos Aires Next step 2'
            ]
        );
        FarmReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Report diary 3 · Maya Almeida Primepost · Primepost'],
            [
                'entry_title' => 'Farm Report diary 3 · Maya Almeida Primepost · Primepost',
                'happened_at' => '2026-12-07 10:15:00',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Buenos Aires Next step 3'
            ]
        );
        FarmReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Report diary 4 · Owen Costa Primepost · Primepost'],
            [
                'entry_title' => 'Farm Report diary 4 · Owen Costa Primepost · Primepost',
                'happened_at' => '2026-12-08 11:15:00',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Buenos Aires Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-report-open'],
            [
                'title' => 'How Primepost opens Farm Report',
                'excerpt' => 'Open Primepost when the farm in Buenos Aires needs Farm Report handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Primepost in Buenos Aires runs Farm Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-report-monday'],
            [
                'title' => 'Farm Report Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Report, then Money · Primepost, then Diary · Primepost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
