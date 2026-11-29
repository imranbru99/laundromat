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
                'phone' => '(503) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cyclehauslaundry.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@cyclehauslaundry.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cyclehaus Laundry',
            'company_phone' => '(503) 555-0168',
            'company_email' => 'hello@cyclehauslaundry.example',
            'whatsapp' => '15035550168',
            'service_area' => 'Hawthorne, Buckman, Sellwood & Inner SE Portland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wash Dry Fold (bag)', 'sku' => 'WDF-BAG', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Comforter Specialty', 'sku' => 'WDF-COM', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Commercial Linen Turn', 'sku' => 'COM-LIN', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'HE Detergent Bottle', 'sku' => 'RTL-DET', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 80],
            ['name' => 'Softener Pack', 'sku' => 'RTL-SFT', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 7, 'stock_qty' => 120],
            ['name' => 'Loyalty Card Reload $20', 'sku' => 'CARD-20', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 20, 'stock_qty' => 999],
            ['name' => 'Mesh Bag (retail)', 'sku' => 'RTL-MESH', 'category' => 'retail', 'unit_cost' => 3, 'unit_price' => 9, 'stock_qty' => 60],
            ['name' => 'Dryer Sheet Box', 'sku' => 'RTL-DRY', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Noah Ellis', 'email' => 'noah@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Belmont St'],
            ['name' => 'Maya Soto', 'email' => 'maya@hawthorneairbnb.com', 'phone' => '(503) 555-3310', 'company' => 'Hawthorne Stays', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '3500 SE Hawthorne Blvd'],
            ['name' => 'Chris Park', 'email' => 'ops@buckmancafe.com', 'phone' => '(503) 555-3399', 'company' => 'Buckman Cafe', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '800 SE 28th Ave'],
            ['name' => 'Lila Grant', 'email' => 'lila.grant@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '2100 SE Holgate Blvd'],
            ['name' => 'Evan Brooks', 'email' => 'evan@sellwoodclinic.com', 'phone' => '(503) 555-3177', 'company' => 'Sellwood Clinic', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE Bybee Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Drop-off fold — Noah weekly', 'service_type' => 'fold', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 56],
            ['customer' => 1, 'title' => 'Linen turn — Hawthorne Stays', 'service_type' => 'commercial', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'Cafe towels — Buckman', 'service_type' => 'commercial', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 260],
            ['customer' => 3, 'title' => 'Comforter load — Grant', 'service_type' => 'comforter', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 44, 'final_amount' => 44],
            ['customer' => 4, 'title' => 'Card top-ups — clinic staff', 'service_type' => 'card', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 100, 'final_amount' => 100],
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
                    'notes' => 'Seeded demo job for Cyclehaus ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Drop-off ready — Noah Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Linen pickup — Hawthorne Stays'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'commercial',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Load a Comforter Without a Damp Core',
                'excerpt' => 'Cycle choice beats running the dryer twice.',
                'cover' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cyclehaus guides bulky loads so bedding finishes dry without scorching outer layers.",
            ],
            [
                'title' => 'Drop-Off Notes That Actually Help Folders',
                'excerpt' => 'Scent, hangers, and keep-together pairs matter.',
                'cover' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1200&q=80',
                'body' => "A 20-second note on the ticket prevents mixed households and wrong starch.",
            ],
            [
                'title' => 'Keeping Card Readers Online',
                'excerpt' => 'Uptime is a guest experience feature.',
                'cover' => 'https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log machine issues the same shift so Hawthorne regulars are not stuck mid-cycle.",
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
            ['category' => 'issues', 'title' => 'Dryer stopped mid-cycle', 'body' => "1. Note the machine number.
2. Alert the attendant.
3. Log downtime in admin.
4. Offer a free restart when fixed."],
            ['category' => 'issues', 'title' => 'Drop-off bag returned incomplete', 'body' => "Recount against the ticket photo, check the fold table, and contact the guest before the pickup window."],
            ['category' => 'guides', 'title' => 'Prep a wash-dry-fold bag', 'body' => "1. Empty pockets.
2. Separate delicates.
3. Write scent preference.
4. Zip and tag the bag."],
            ['category' => 'guides', 'title' => 'From drop-off to ready text', 'body' => "Intake.
Ticket.
Wash.
Dry.
Fold.
Ready notice.
Pickup."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a bag/account job.
3. Schedule pickups.
4. Track soap retail stock.
5. Invoice commercial accounts.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bags, inventory, invoices, scheduling.
Staff: floor intake and machine notes."],
            ['category' => 'troubleshoot', 'title' => 'Washer shows offline but is running', 'body' => "Confirm the sensor note, clear the stale downtime flag, and recheck the floor board."],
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
