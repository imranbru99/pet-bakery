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
                'phone' => '(303) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@crumbtailbakery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@crumbtailbakery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crumbtail Bakery',
            'company_phone' => '(303) 555-0156',
            'company_email' => 'hello@crumbtailbakery.example',
            'whatsapp' => '13035550156',
            'service_area' => 'Boulder, Louisville, Longmont, Lafayette & Front Range pickup',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Dog Cookie Dozen', 'sku' => 'BAK-DOG-DZ', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Cat Treat Jar', 'sku' => 'BAK-CAT-JR', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 14, 'stock_qty' => 160],
            ['name' => 'Custom Cake (small)', 'sku' => 'BAK-CAKE-S', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Subscription Box Month', 'sku' => 'BAK-SUB', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 36, 'stock_qty' => 999],
            ['name' => 'Wholesale Tray (24)', 'sku' => 'BAK-WH-24', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 72, 'stock_qty' => 40],
            ['name' => 'Party Platter', 'sku' => 'BAK-PARTY', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Flour & Mix Kit', 'sku' => 'SUP-MIX', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Frosting Color Set', 'sku' => 'SUP-FRST', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 10, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Grant', 'email' => 'lila@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1200 Pearl St'],
            ['name' => 'Omar Diaz', 'email' => 'omar@foothillspets.com', 'phone' => '(303) 555-3310', 'company' => 'Foothills Pets', 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027', 'address' => '800 Main St'],
            ['name' => 'Elena Park', 'email' => 'ops@longmontcafe.co', 'phone' => '(303) 555-3399', 'company' => 'Longmont Cafe Co', 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '400 Main St'],
            ['name' => 'Theo Nash', 'email' => 'theo.nash@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Lafayette', 'state' => 'CO', 'zip' => '80026', 'address' => '210 S Public Rd'],
            ['name' => 'Mira Cole', 'email' => 'mira@flatironrescue.org', 'phone' => '(303) 555-3177', 'company' => 'Flatiron Rescue', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80304', 'address' => '3000 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Cookie dozen — Grant birthday', 'service_type' => 'cookies', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 36],
            ['customer' => 1, 'title' => 'Custom cake — Foothills Pets', 'service_type' => 'cake', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 72],
            ['customer' => 2, 'title' => 'Wholesale trays — Longmont Cafe', 'service_type' => 'wholesale', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 288],
            ['customer' => 3, 'title' => 'Party pack — Flatiron Rescue', 'service_type' => 'party', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 210, 'final_amount' => 205],
            ['customer' => 4, 'title' => 'Subscription box — Nash', 'service_type' => 'sub_box', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 36, 'final_amount' => 36],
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
                    'notes' => 'Seeded demo job for Crumbtail ERP.',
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
            ['title' => 'Cake consult — Grant'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale pickup — Longmont'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Keep Treats Pet-Safe',
                'excerpt' => 'Ingredient lists should be readable at a glance.',
                'cover' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=80',
                'body' => "Crumbtail posts allergens on every tray and never uses xylitol in dog recipes.",
            ],
            [
                'title' => 'Planning a Pupcake Pickup Window',
                'excerpt' => 'Frosting sets on a schedule — so should your party.',
                'cover' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book cake pickups with buffer so celebrations are not waiting on a warm oven.",
            ],
            [
                'title' => 'Wholesale Trays for Boulder Cafes',
                'excerpt' => 'Lot labels and reorder cadence beat last-minute panic.',
                'cover' => 'https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners see shelf-life notes on every wholesale invoice.",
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
            ['category' => 'issues', 'title' => 'Cake not ready at promised pickup', 'body' => "1. Check order notes for flavor changes.
2. Confirm oven batch time.
3. Offer interim cookies if delayed.
4. Update the job record."],
            ['category' => 'issues', 'title' => 'Customer reports soft stool after treats', 'body' => "Pause that recipe, review lot ingredients, and advise contacting their vet for medical concerns."],
            ['category' => 'guides', 'title' => 'Ordering a custom celebration cake', 'body' => "1. Share date and pet size.
2. Pick frosting colors.
3. Confirm allergens.
4. Choose pickup window."],
            ['category' => 'guides', 'title' => 'From mix to counter', 'body' => "Batch ticket.
Bake.
Cool.
Label.
Stage for pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order/batch job.
3. Schedule pickups.
4. Track ingredients and trays.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and kitchen-facing updates."],
            ['category' => 'troubleshoot', 'title' => 'Flour kit shows zero mid-week', 'body' => "Return unused mix kits on completed batches. Adjust stock after delivery. Check open jobs holding supplies."],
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
