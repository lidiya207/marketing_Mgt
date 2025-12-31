<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\CampaignPerformance;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@marketing.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Marketing Staff Users
        User::create([
            'name' => 'Marketing Staff',
            'email' => 'marketing@marketing.com',
            'password' => Hash::make('password'),
            'role' => 'marketing_staff',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'John Marketer',
            'email' => 'john@marketing.com',
            'password' => Hash::make('password'),
            'role' => 'marketing_staff',
            'is_active' => true,
        ]);

        // Create Sample Products
        $products = [
            [
                'name' => 'Premium Software Suite',
                'description' => 'Complete business software solution',
                'sku' => 'PSS-001',
                'price' => 299.99,
                'category' => 'Software',
                'stock_quantity' => 1000,
                'is_active' => true,
            ],
            [
                'name' => 'Marketing Analytics Tool',
                'description' => 'Advanced marketing analytics and reporting',
                'sku' => 'MAT-001',
                'price' => 199.99,
                'category' => 'Software',
                'stock_quantity' => 500,
                'is_active' => true,
            ],
            [
                'name' => 'CRM Platform',
                'description' => 'Customer relationship management system',
                'sku' => 'CRM-001',
                'price' => 399.99,
                'category' => 'Software',
                'stock_quantity' => 750,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Sample Campaigns
        $campaign1 = Campaign::create([
            'name' => 'Spring Product Launch',
            'description' => 'Launch campaign for new product line',
            'product_id' => 1,
            'created_by' => 2,
            'start_date' => now()->subDays(30),
            'end_date' => now()->addDays(30),
            'budget' => 10000.00,
            'status' => 'active',
            'target_audience' => 'Small to medium businesses',
            'channels' => 'email,social,web',
        ]);

        $campaign2 = Campaign::create([
            'name' => 'Analytics Tool Promotion',
            'description' => 'Promotional campaign for analytics tool',
            'product_id' => 2,
            'created_by' => 2,
            'start_date' => now()->subDays(15),
            'end_date' => now()->addDays(45),
            'budget' => 5000.00,
            'status' => 'active',
            'target_audience' => 'Marketing professionals',
            'channels' => 'email,social',
        ]);

        // Create Sample Leads
        $leadStatuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
        $sources = ['landing_page', 'social_media', 'email', 'referral'];

        for ($i = 1; $i <= 20; $i++) {
            Lead::create([
                'campaign_id' => $i <= 10 ? $campaign1->id : $campaign2->id,
                'name' => 'Lead ' . $i,
                'email' => 'lead' . $i . '@example.com',
                'phone' => '+1-555-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'company' => 'Company ' . $i,
                'status' => $leadStatuses[array_rand($leadStatuses)],
                'notes' => 'Sample lead notes for lead ' . $i,
                'source' => $sources[array_rand($sources)],
                'score' => rand(1, 100),
                'assigned_to' => rand(2, 3),
                'contacted_at' => $i % 3 == 0 ? now()->subDays(rand(1, 10)) : null,
            ]);
        }

        // Create Sample Campaign Performance Data
        foreach ([$campaign1, $campaign2] as $campaign) {
            for ($day = 0; $day < 30; $day++) {
                $date = now()->subDays($day);
                $impressions = rand(1000, 5000);
                $clicks = rand(50, 500);
                $conversions = rand(5, 50);
                
                CampaignPerformance::create([
                    'campaign_id' => $campaign->id,
                    'date' => $date,
                    'impressions' => $impressions,
                    'clicks' => $clicks,
                    'conversions' => $conversions,
                    'cost' => rand(100, 500),
                    'revenue' => $conversions * rand(50, 200),
                ]);
            }
        }
    }
}

