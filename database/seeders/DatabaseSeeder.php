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
                'phone' => '(615) 555-1001',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@harborlightchurchtravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-1001',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@harborlightchurchtravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-1001',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborlight Church Travel',
            'company_phone' => '(615) 555-1001',
            'company_email' => 'hello@harborlightchurchtravel.example',
            'whatsapp' => '16155551001',
            'service_area' => 'Nashville, Franklin, Murfreesboro & Middle Tennessee churches',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Church Trip Brief', 'sku' => 'HL-BRIEF', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Mission Team Desk', 'sku' => 'HL-MISS', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Pilgrimage Itinerary', 'sku' => 'HL-PILG', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Choir & Youth Retreat', 'sku' => 'HL-RET', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Lodging & Transport Block', 'sku' => 'HL-LODGE', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Name-Tag Credit Pack', 'sku' => 'HL-TAG', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'HL-INS', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 115, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'HL-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1200 Broadway'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@franklinchurch.example', 'phone' => '(615) 555-3310', 'company' => 'Franklin Fellowship Travel', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '100 2nd Ave S'],
            ['name' => 'Priya Singh', 'email' => 'ops@murfreesboromissions.example', 'phone' => '(615) 555-3399', 'company' => 'Murfreesboro Missions Net', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '200 E Main St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '4004 Hillsboro Pike'],
            ['name' => 'Grace Kim', 'email' => 'grace@midtnenchurch.example', 'phone' => '(615) 555-3177', 'company' => 'Middle TN Church League', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37209', 'address' => '51st Ave N'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 195],
            ['customer' => 1, 'title' => 'Mission desk - Franklin Fellowship', 'service_type' => 'mission', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Pilgrimage - Murfreesboro Missions', 'service_type' => 'pilgrimage', 'status' => 'quoted', 'sq_ft' => 14, 'quoted_amount' => 560],
            ['customer' => 3, 'title' => 'Retreat - Navarro', 'service_type' => 'retreat', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 285, 'final_amount' => 285],
            ['customer' => 4, 'title' => 'Lodging block - Middle TN Church', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 245, 'final_amount' => 245],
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
                    'notes' => 'Seeded demo job for Harborlight ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Mission desk - Franklin Fellowship'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'mission',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Church Trip Briefs Need Headcount on Day One',
                'excerpt' => 'A vague mission wishlist creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1478144599472-951c253f7333?auto=format&fit=crop&w=1200&q=80',
                'body' => "Harborlight keeps team roles and lodging holds on one Nashville board.",
            ],
            [
                'title' => 'Mission Desks Fail Without Passport Windows',
                'excerpt' => 'A packing list is not a visa plan.',
                'cover' => 'https://images.unsplash.com/photo-1531058029182-2e5d01ce4958?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mission jobs attach passport checklists before tickets.",
            ],
            [
                'title' => 'Pilgrimage Itineraries Need Worship Blocks',
                'excerpt' => 'A sightseeing list is not a ministry day.',
                'cover' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pilgrimage jobs publish site visits and rest windows.",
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
            ['category' => 'issues', 'title' => 'Lodging hold expired after mission roster locked', 'body' => "Open the lodging job, reconfirm rooms, and adjust the coach count."],
            ['category' => 'issues', 'title' => 'Pilgrimage site visit missing after itinerary shared', 'body' => "Pull the pilgrimage job, attach the site window, then re-share."],
            ['category' => 'guides', 'title' => 'First church trip brief checklist', 'body' => "1. List ministry goals and headcount.
2. Note passport and medical needs.
3. Share lodging budget band.
4. Flag youth vs adult ratios."],
            ['category' => 'guides', 'title' => 'From brief to boarding', 'body' => "Brief.
Mission desk.
Pilgrimage or retreat.
Lodging block.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add congregations.
2. Create church trips.
3. Schedule briefs.
4. Track name-tag packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Name-tag inventory shows zero mid-season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
