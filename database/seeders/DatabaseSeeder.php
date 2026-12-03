<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TelemedicineBasicRecord;
use App\Models\TelemedicineBasicParty;
use App\Models\TelemedicineBasicCash;
use App\Models\TelemedicineBasicCrew;
use App\Models\TelemedicineBasicSupply;
use App\Models\TelemedicineBasicDiary;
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
                'name' => 'Crownandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000329',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@telemedicine-basic.test'],
            [
                'name' => 'Mateo Oliveira Crownandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000003291',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@telemedicine-basic.test'],
            [
                'name' => 'Sofia Santos Crownandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000003292',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownandco',
            'legal_name' => 'Crownandco Telemedicine Basic',
            'tagline' => 'Telemedicine Basic in Toronto',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '429 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000329',
            'company_email' => 'hello@telemedicine-basic.test',
            'whatsapp' => '100000329',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'CROW-0329',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TelemedicineBasicRecord::query()->updateOrCreate(
            ['chart_no' => 'Telemedicine Basic record 1 · Mateo Oliveira Crownandco · Crownandco'],
            [
                'chart_no' => 'Telemedicine Basic record 1 · Mateo Oliveira Crownandco · Crownandco',
                'clinician_name' => 'Mateo Oliveira Crownandco',
                'fee_amount' => 1491.00,
                'priority_band' => 'low',
                'money_amount' => 1491.00,
                'window_end' => '2026-12-06 08:15:00'
            ]
        );
        TelemedicineBasicRecord::query()->updateOrCreate(
            ['chart_no' => 'Telemedicine Basic record 2 · Sofia Santos Crownandco · Crownandco'],
            [
                'chart_no' => 'Telemedicine Basic record 2 · Sofia Santos Crownandco · Crownandco',
                'clinician_name' => 'Sofia Santos Crownandco',
                'fee_amount' => 1515.00,
                'priority_band' => 'normal',
                'money_amount' => 1515.00,
                'window_end' => '2026-12-07 09:15:00'
            ]
        );
        TelemedicineBasicRecord::query()->updateOrCreate(
            ['chart_no' => 'Telemedicine Basic record 3 · Camila Oliveira Crownandco · Crownandco'],
            [
                'chart_no' => 'Telemedicine Basic record 3 · Camila Oliveira Crownandco · Crownandco',
                'clinician_name' => 'Camila Oliveira Crownandco',
                'fee_amount' => 1539.00,
                'priority_band' => 'high',
                'money_amount' => 1539.00,
                'window_end' => '2026-12-08 10:15:00'
            ]
        );
        TelemedicineBasicRecord::query()->updateOrCreate(
            ['chart_no' => 'Telemedicine Basic record 4 · Andre Santos Crownandco · Crownandco'],
            [
                'chart_no' => 'Telemedicine Basic record 4 · Andre Santos Crownandco · Crownandco',
                'clinician_name' => 'Andre Santos Crownandco',
                'fee_amount' => 1563.00,
                'priority_band' => 'urgent',
                'money_amount' => 1563.00,
                'window_end' => '2026-12-09 11:15:00'
            ]
        );
        TelemedicineBasicParty::query()->updateOrCreate(
            ['patient_name' => 'Telemedicine Basic party 1 · Lucia Oliveira Crownandco · Crownandco'],
            [
                'patient_name' => 'Telemedicine Basic party 1 · Lucia Oliveira Crownandco · Crownandco',
                'chart_no' => 'Toronto Chart 1',
                'visit_count' => 61,
                'next_visit' => '2026-12-06',
                'priority_band' => 'low',
                'renewal_on' => '2026-12-06'
            ]
        );
        TelemedicineBasicParty::query()->updateOrCreate(
            ['patient_name' => 'Telemedicine Basic party 2 · Diego Santos Crownandco · Crownandco'],
            [
                'patient_name' => 'Telemedicine Basic party 2 · Diego Santos Crownandco · Crownandco',
                'chart_no' => 'Toronto Chart 2',
                'visit_count' => 66,
                'next_visit' => '2026-12-07',
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-07'
            ]
        );
        TelemedicineBasicParty::query()->updateOrCreate(
            ['patient_name' => 'Telemedicine Basic party 3 · Valentina Oliveira Crownandco · Crownandco'],
            [
                'patient_name' => 'Telemedicine Basic party 3 · Valentina Oliveira Crownandco · Crownandco',
                'chart_no' => 'Toronto Chart 3',
                'visit_count' => 71,
                'next_visit' => '2026-12-08',
                'priority_band' => 'high',
                'renewal_on' => '2026-12-08'
            ]
        );
        TelemedicineBasicParty::query()->updateOrCreate(
            ['patient_name' => 'Telemedicine Basic party 4 · Noah Santos Crownandco · Crownandco'],
            [
                'patient_name' => 'Telemedicine Basic party 4 · Noah Santos Crownandco · Crownandco',
                'chart_no' => 'Toronto Chart 4',
                'visit_count' => 76,
                'next_visit' => '2026-12-09',
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-09'
            ]
        );
        TelemedicineBasicCash::query()->updateOrCreate(
            ['reference_code' => 'Telemedicine Basic cash 1 · Isabella Oliveira Crownandco · Crownandco'],
            [
                'reference_code' => 'Telemedicine Basic cash 1 · Isabella Oliveira Crownandco · Crownandco',
                'receipt_sent' => true,
                'issued_on' => '2026-12-06',
                'tax_amount' => 1513.00,
                'paid_amount' => 1513.00,
                'method_name' => 'cash'
            ]
        );
        TelemedicineBasicCash::query()->updateOrCreate(
            ['reference_code' => 'Telemedicine Basic cash 2 · Leo Santos Crownandco · Crownandco'],
            [
                'reference_code' => 'Telemedicine Basic cash 2 · Leo Santos Crownandco · Crownandco',
                'receipt_sent' => false,
                'issued_on' => '2026-12-07',
                'tax_amount' => 1537.00,
                'paid_amount' => 1537.00,
                'method_name' => 'card'
            ]
        );
        TelemedicineBasicCash::query()->updateOrCreate(
            ['reference_code' => 'Telemedicine Basic cash 3 · Maya Oliveira Crownandco · Crownandco'],
            [
                'reference_code' => 'Telemedicine Basic cash 3 · Maya Oliveira Crownandco · Crownandco',
                'receipt_sent' => true,
                'issued_on' => '2026-12-08',
                'tax_amount' => 1561.00,
                'paid_amount' => 1561.00,
                'method_name' => 'transfer'
            ]
        );
        TelemedicineBasicCash::query()->updateOrCreate(
            ['reference_code' => 'Telemedicine Basic cash 4 · Owen Santos Crownandco · Crownandco'],
            [
                'reference_code' => 'Telemedicine Basic cash 4 · Owen Santos Crownandco · Crownandco',
                'receipt_sent' => false,
                'issued_on' => '2026-12-09',
                'tax_amount' => 1585.00,
                'paid_amount' => 1585.00,
                'method_name' => 'credit'
            ]
        );
        TelemedicineBasicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Telemedicine Basic crew 1 · Mateo Oliveira Crownandco · Crownandco'],
            [
                'emergency_name' => 'Telemedicine Basic crew 1 · Mateo Oliveira Crownandco · Crownandco',
                'language_name' => 'Mateo Oliveira Crownandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-06',
                'active_crew' => true,
                'crew_note' => 'Telemedicine Basic crew 1 · Mateo Oliveira Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1524.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.'
            ]
        );
        TelemedicineBasicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Telemedicine Basic crew 2 · Sofia Santos Crownandco · Crownandco'],
            [
                'emergency_name' => 'Telemedicine Basic crew 2 · Sofia Santos Crownandco · Crownandco',
                'language_name' => 'Sofia Santos Crownandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-07',
                'active_crew' => false,
                'crew_note' => 'Telemedicine Basic crew 2 · Sofia Santos Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1548.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.'
            ]
        );
        TelemedicineBasicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Telemedicine Basic crew 3 · Camila Oliveira Crownandco · Crownandco'],
            [
                'emergency_name' => 'Telemedicine Basic crew 3 · Camila Oliveira Crownandco · Crownandco',
                'language_name' => 'Camila Oliveira Crownandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-08',
                'active_crew' => true,
                'crew_note' => 'Telemedicine Basic crew 3 · Camila Oliveira Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1572.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.'
            ]
        );
        TelemedicineBasicCrew::query()->updateOrCreate(
            ['emergency_name' => 'Telemedicine Basic crew 4 · Andre Santos Crownandco · Crownandco'],
            [
                'emergency_name' => 'Telemedicine Basic crew 4 · Andre Santos Crownandco · Crownandco',
                'language_name' => 'Andre Santos Crownandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-09',
                'active_crew' => false,
                'crew_note' => 'Telemedicine Basic crew 4 · Andre Santos Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1596.00 CAD. It belongs on the Crew · Toronto book and is not reused by another application.'
            ]
        );
        TelemedicineBasicSupply::query()->updateOrCreate(
            ['sku_code' => 'Telemedicine Basic supply 1 · Lucia Oliveira Crownandco · Crownandco'],
            [
                'sku_code' => 'Telemedicine Basic supply 1 · Lucia Oliveira Crownandco · Crownandco',
                'next_delivery' => '2026-12-06',
                'contact_name' => 'Lucia Oliveira Crownandco',
                'min_order' => 61,
                'contract_until' => '2026-12-06',
                'currency_code' => 'Toronto Currency 1'
            ]
        );
        TelemedicineBasicSupply::query()->updateOrCreate(
            ['sku_code' => 'Telemedicine Basic supply 2 · Diego Santos Crownandco · Crownandco'],
            [
                'sku_code' => 'Telemedicine Basic supply 2 · Diego Santos Crownandco · Crownandco',
                'next_delivery' => '2026-12-07',
                'contact_name' => 'Diego Santos Crownandco',
                'min_order' => 66,
                'contract_until' => '2026-12-07',
                'currency_code' => 'Toronto Currency 2'
            ]
        );
        TelemedicineBasicSupply::query()->updateOrCreate(
            ['sku_code' => 'Telemedicine Basic supply 3 · Valentina Oliveira Crownandco · Crownandco'],
            [
                'sku_code' => 'Telemedicine Basic supply 3 · Valentina Oliveira Crownandco · Crownandco',
                'next_delivery' => '2026-12-08',
                'contact_name' => 'Valentina Oliveira Crownandco',
                'min_order' => 71,
                'contract_until' => '2026-12-08',
                'currency_code' => 'Toronto Currency 3'
            ]
        );
        TelemedicineBasicSupply::query()->updateOrCreate(
            ['sku_code' => 'Telemedicine Basic supply 4 · Noah Santos Crownandco · Crownandco'],
            [
                'sku_code' => 'Telemedicine Basic supply 4 · Noah Santos Crownandco · Crownandco',
                'next_delivery' => '2026-12-09',
                'contact_name' => 'Noah Santos Crownandco',
                'min_order' => 76,
                'contract_until' => '2026-12-09',
                'currency_code' => 'Toronto Currency 4'
            ]
        );
        TelemedicineBasicDiary::query()->updateOrCreate(
            ['next_step' => 'Telemedicine Basic diary 1 · Isabella Oliveira Crownandco · Crownandco'],
            [
                'next_step' => 'Telemedicine Basic diary 1 · Isabella Oliveira Crownandco · Crownandco',
                'happened_at' => '2026-12-06 08:15:00',
                'entry_body' => 'Telemedicine Basic diary 1 · Isabella Oliveira Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1546.00 CAD. It belongs on the Diary · Crownandco book and is not reused by another application.',
                'minutes_spent' => 61,
                'cost_impact' => 1546.00,
                'public_flag' => true
            ]
        );
        TelemedicineBasicDiary::query()->updateOrCreate(
            ['next_step' => 'Telemedicine Basic diary 2 · Leo Santos Crownandco · Crownandco'],
            [
                'next_step' => 'Telemedicine Basic diary 2 · Leo Santos Crownandco · Crownandco',
                'happened_at' => '2026-12-07 09:15:00',
                'entry_body' => 'Telemedicine Basic diary 2 · Leo Santos Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1570.00 CAD. It belongs on the Diary · Crownandco book and is not reused by another application.',
                'minutes_spent' => 66,
                'cost_impact' => 1570.00,
                'public_flag' => false
            ]
        );
        TelemedicineBasicDiary::query()->updateOrCreate(
            ['next_step' => 'Telemedicine Basic diary 3 · Maya Oliveira Crownandco · Crownandco'],
            [
                'next_step' => 'Telemedicine Basic diary 3 · Maya Oliveira Crownandco · Crownandco',
                'happened_at' => '2026-12-08 10:15:00',
                'entry_body' => 'Telemedicine Basic diary 3 · Maya Oliveira Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1594.00 CAD. It belongs on the Diary · Crownandco book and is not reused by another application.',
                'minutes_spent' => 71,
                'cost_impact' => 1594.00,
                'public_flag' => true
            ]
        );
        TelemedicineBasicDiary::query()->updateOrCreate(
            ['next_step' => 'Telemedicine Basic diary 4 · Owen Santos Crownandco · Crownandco'],
            [
                'next_step' => 'Telemedicine Basic diary 4 · Owen Santos Crownandco · Crownandco',
                'happened_at' => '2026-12-09 11:15:00',
                'entry_body' => 'Telemedicine Basic diary 4 · Owen Santos Crownandco · Crownandco is a healthcare row for Crownandco in Toronto, Canada. The amount on this row is 1618.00 CAD. It belongs on the Diary · Crownandco book and is not reused by another application.',
                'minutes_spent' => 76,
                'cost_impact' => 1618.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'telemedicine-basic-open'],
            [
                'title' => 'How Crownandco opens Telemedicine Basic',
                'excerpt' => 'Telemedicine Basic is the operating desk Crownandco uses in Toronto for healthcare work: customers, stock, money, and the people on the clinic.',
                'body' => 'Crownandco in Toronto runs Telemedicine Basic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'telemedicine-basic-monday'],
            [
                'title' => 'Telemedicine Basic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Telemedicine Basic, then Money · Crownandco, then Diary · Crownandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
