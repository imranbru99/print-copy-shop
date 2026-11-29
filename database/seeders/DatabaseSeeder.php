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
                'phone' => '(303) 555-0811',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inkfoldcopy.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@inkfoldcopy.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0811',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Inkfold Copy Lab',
            'company_phone' => '(303) 555-0811',
            'company_email' => 'hello@inkfoldcopy.example',
            'whatsapp' => '13035550811',
            'service_area' => 'Denver, Aurora, Lakewood, Boulder & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'B&W Copy 500 Pages', 'sku' => 'PC-BW', 'category' => 'service', 'unit_cost' => 0.04, 'unit_price' => 0.09, 'stock_qty' => 999],
            ['name' => 'Digital Color 250 Sheets', 'sku' => 'PC-COL', 'category' => 'service', 'unit_cost' => 0.18, 'unit_price' => 0.42, 'stock_qty' => 999],
            ['name' => 'Spiral Binding Set', 'sku' => 'PC-BIND', 'category' => 'service', 'unit_cost' => 4.5, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Large Scan Hour', 'sku' => 'PC-SCAN', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Copy Paper Ream', 'sku' => 'SUP-PAP', 'category' => 'supplies', 'unit_cost' => 6.5, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Toner Cart Credit', 'sku' => 'SUP-TON', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Binder Coil Pack', 'sku' => 'SUP-COIL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Rush Packet Fee', 'sku' => 'PC-RUSH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Patel', 'email' => 'nora@example.com', 'phone' => '(303) 555-8601', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Blake St'],
            ['name' => 'Chris Alvarez', 'email' => 'chris@milehighlaw.example', 'phone' => '(303) 555-8610', 'company' => 'Mile High Law', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '999 17th St'],
            ['name' => 'Elena Brooks', 'email' => 'ops@auroraclinic.org', 'phone' => '(303) 555-8699', 'company' => 'Aurora Clinic Group', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1400 S Havana'],
            ['name' => 'Drew Kim', 'email' => 'drew.kim@example.com', 'phone' => '(303) 555-8688', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '300 Wadsworth'],
            ['name' => 'Sam Rivera', 'email' => 'sam@boulderstart.example', 'phone' => '(303) 555-8677', 'company' => 'Boulder Start Hub', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'B&W copies — Patel binder set', 'service_type' => 'bw', 'status' => 'scheduled', 'sq_ft' => 800, 'quoted_amount' => 72],
            ['customer' => 1, 'title' => 'Digital color — Mile High Law', 'service_type' => 'color', 'status' => 'in_progress', 'sq_ft' => 400, 'quoted_amount' => 168],
            ['customer' => 2, 'title' => 'Spiral binding — Aurora Clinic', 'service_type' => 'bind', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Large scan — Kim archive', 'service_type' => 'scan', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 225],
            ['customer' => 4, 'title' => 'Rush packet — Boulder Start', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 55, 'final_amount' => 55],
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
                    'notes' => 'Seeded demo job for Inkfold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'File intake — Nora Patel'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Proof review — Mile High Law'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Same-Day Tickets Need Finish Windows',
                'excerpt' => 'Queues without times frustrate offices.',
                'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inkfold shows finish estimates before you leave the counter.",
            ],
            [
                'title' => 'Paper Grades Belong on the Job Ticket',
                'excerpt' => 'Stock swaps change color.',
                'cover' => 'https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track reams and toner so reprints match the first set.",
            ],
            [
                'title' => 'Binding Coils Are Inventory, Not Afterthoughts',
                'excerpt' => 'Covers fail without stock.',
                'cover' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Spiral jobs reserve coils before the finish bench opens.",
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
            ['category' => 'issues', 'title' => 'Wrong paper pulled for a color job', 'body' => "1. Hold the run.
2. Match ticket stock.
3. Quarantine wrong reams.
4. Restart with logged grade."],
            ['category' => 'issues', 'title' => 'Collate order flipped mid-packet', 'body' => "Pause the finisher, recount stacks against the ticket, and re-collate before stapling."],
            ['category' => 'guides', 'title' => 'Prep files for a copy quote', 'body' => "1. Export PDF.
2. Note page count.
3. Choose paper.
4. Pick finish."],
            ['category' => 'guides', 'title' => 'From walk-in to invoice', 'body' => "Intake.
Quote.
Print.
Finish.
Pick-up.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create copy tickets.
3. Schedule finish slots.
4. Track paper and toner.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: counter updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Toner shows zero mid-run', 'body' => "Check open tickets holding carts. Release unused stock. Reorder under min."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
