<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\CustomField;
use App\Models\CustomFieldOption;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $organization = Organization::query()->create([
            'name' => 'Orbit Growth Partners',
            'slug' => 'orbit-growth-partners',
            'industry' => 'B2B SaaS',
            'country' => 'US',
            'settings' => [
                'crm_pipeline' => ['lead', 'qualified', 'customer'],
            ],
        ]);

        $admin = User::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Ava Bennett',
            'email' => 'admin@orbitcrm.test',
            'password' => 'password',
            'role' => 'sales_manager',
        ]);

        $industryField = CustomField::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Industry Vertical',
            'slug' => 'industry_vertical',
            'type' => 'select',
            'is_required' => false,
        ]);

        foreach ([
            ['label' => 'Healthcare', 'value' => 'healthcare'],
            ['label' => 'Fintech', 'value' => 'fintech'],
            ['label' => 'Retail', 'value' => 'retail'],
        ] as $option) {
            CustomFieldOption::query()->create([
                'custom_field_id' => $industryField->id,
                'label' => $option['label'],
                'value' => $option['value'],
            ]);
        }

        CustomField::query()->create([
            'organization_id' => $organization->id,
            'name' => 'Renewal Date',
            'slug' => 'renewal_date',
            'type' => 'date',
            'is_required' => false,
        ]);

        Contact::query()->create([
            'organization_id' => $organization->id,
            'owner_id' => $admin->id,
            'first_name' => 'Daniel',
            'last_name' => 'Foster',
            'email' => 'daniel.foster@northstar.example',
            'phone' => '+1-202-555-0178',
            'company' => 'Northstar Health',
            'job_title' => 'Procurement Director',
            'source' => 'linkedin',
            'status' => 'qualified',
            'notes' => 'Interested in enterprise rollout for Q3.',
            'last_contacted_at' => now()->subDays(3),
        ]);
    }
}
