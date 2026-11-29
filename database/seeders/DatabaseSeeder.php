<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0150',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kineticfieldsports.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0150',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@kineticfieldsports.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0150',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kineticfield Sports Medicine',
            'company_phone' => '(303) 555-0150',
            'company_email' => 'hello@kineticfieldsports.example',
            'whatsapp' => '13035550150',
            'service_area' => 'Boulder, Louisville, Lafayette, Longmont & Front Range athletes',
            'tax_rate' => '8.845',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Injury Consult Visit', 'sku' => 'SM-CONSULT', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Ultrasound Assess Visit', 'sku' => 'SM-US', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Joint Injection Visit', 'sku' => 'SM-INJ', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Knee Brace Loan (week)', 'sku' => 'EQ-BRACE', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 30],
            ['name' => 'Ankle Brace Kit', 'sku' => 'SUP-ANK', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 58, 'stock_qty' => 40],
            ['name' => 'Tape & Wrap Pack', 'sku' => 'SUP-TAPE', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 100],
            ['name' => 'RTP Criteria Pack', 'sku' => 'DOC-RTP', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Concussion Pathway Block', 'sku' => 'SM-CONC', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1200 Pearl St'],
            ['name' => 'Coach Mia Tran', 'email' => 'mia@flatironfc.com', 'phone' => '(303) 555-3310', 'company' => 'Flatiron FC', 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027', 'address' => '900 W Dillon Rd'],
            ['name' => 'Sam Ortiz', 'email' => 'ops@lafayetterunning.com', 'phone' => '(303) 555-3399', 'company' => 'Lafayette Running Club', 'city' => 'Lafayette', 'state' => 'CO', 'zip' => '80026', 'address' => '400 E Simpson St'],
            ['name' => 'Riley Chen', 'email' => 'riley.chen@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '500 Main St'],
            ['name' => 'Alex Brooks', 'email' => 'alex@cuclubsports.org', 'phone' => '(303) 555-3177', 'company' => 'CU Club Sports Liaison', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80309', 'address' => 'Stadium Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Injury consult — ankle sprain', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 230],
            ['customer' => 1, 'title' => 'Bracing fit — Flatiron FC', 'service_type' => 'brace', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 2, 'title' => 'Ultrasound — Achilles load pain', 'service_type' => 'us_assess', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'RTP plan — Jordan Hale', 'service_type' => 'rtp', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 480, 'final_amount' => 470],
            ['customer' => 4, 'title' => 'Concussion pathway — club sports', 'service_type' => 'concussion', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 780, 'final_amount' => 760],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Kineticfield ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.845/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Consult — Jordan Hale ankle'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Injury clinic — Flatiron FC'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Return-to-Play Criteria Coaches Can Actually Use',
                'excerpt' => 'Stages beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kineticfield writes strength, pain, and sport-drill checkpoints so clearance is shared.",
            ],
            [
                'title' => 'Saturday Injury Clinics for Weekend Warriors',
                'excerpt' => 'Catch injuries before Monday load.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Weekend clinics reduce the classic 'I ran on it anyway' spiral.",
            ],
            [
                'title' => 'Bracing Inventory That Matches Season Demand',
                'excerpt' => 'Sizes matter mid-season.',
                'cover' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP tracking keeps loaner braces from vanishing when every team needs one.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Athlete returned too early to full load', 'body' => "1. Pause clearance.
2. Reassess pain and strength.
3. Rewrite stage criteria.
4. Notify coach/PT."],
            ['category' => 'issues', 'title' => 'Brace size out of stock', 'body' => "Issue alternate size temporarily, order restock, and note loaner on the athlete job."],
            ['category' => 'guides', 'title' => 'Prep for injury consult', 'body' => "1. Note mechanism and when pain started.
2. Bring prior imaging.
3. List current training load.
4. Wear shorts/tank for exam access."],
            ['category' => 'guides', 'title' => 'From injury to clearance', 'body' => "Consult.
Assess.
Brace or inject if needed.
Rehab stages.
RTP criteria met.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add athletes/clients.
2. Create an injury case.
3. Schedule consults and clinics.
4. Track bracing inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinic and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Brace still marked loaned after return', 'body' => "Close equipment holds on completed cases. Adjust stock after physical count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
