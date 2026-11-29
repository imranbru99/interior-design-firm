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
                'phone' => '(843) 555-0155',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenformstudio.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0155',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@lumenformstudio.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0155',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenform Studio',
            'company_phone' => '(843) 555-0155',
            'company_email' => 'hello@lumenformstudio.example',
            'whatsapp' => '18435550155',
            'service_area' => 'Charleston, Mount Pleasant, Summerville & Lowcountry',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Concept Design Package', 'sku' => 'LUM-CON', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 3200, 'stock_qty' => 40],
            ['name' => 'Space Plan Set', 'sku' => 'LUM-PLAN', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1800, 'stock_qty' => 50],
            ['name' => 'Material Sample Kit', 'sku' => 'LUM-SAMP', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 220, 'stock_qty' => 90],
            ['name' => 'FF&E Procurement Retainer', 'sku' => 'LUM-FFE', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2500, 'stock_qty' => 35],
            ['name' => 'Lighting Plan Package', 'sku' => 'LUM-LIGHT', 'category' => 'service', 'unit_cost' => 480, 'unit_price' => 1350, 'stock_qty' => 45],
            ['name' => 'Install Day Coordination', 'sku' => 'LUM-INST', 'category' => 'service', 'unit_cost' => 550, 'unit_price' => 1500, 'stock_qty' => 60],
            ['name' => 'Textile Yardage Hold', 'sku' => 'LUM-TEX', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 120],
            ['name' => 'Hardware Finish Sample Set', 'sku' => 'LUM-HW', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Brooks', 'email' => 'elena@lowcountryhomes.example', 'phone' => '(843) 555-5501', 'company' => 'Lowcountry Homes LLC', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '40 Broad St'],
            ['name' => 'Theo Grant', 'email' => 'theo@mtppleasantreno.example', 'phone' => '(843) 555-5510', 'company' => 'Mt Pleasant Reno Co', 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '1001 Johnnie Dodds Blvd'],
            ['name' => 'Maya Ortiz', 'email' => 'maya@summervilleinn.example', 'phone' => '(843) 555-5599', 'company' => 'Summerville Inn Suites', 'city' => 'Summerville', 'state' => 'SC', 'zip' => '29483', 'address' => '200 S Main St'],
            ['name' => 'Liam Chen', 'email' => 'liam.chen@example.com', 'phone' => '(843) 555-5588', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '78 Coming St'],
            ['name' => 'Sophie Hale', 'email' => 'sophie@harborviewboutique.example', 'phone' => '(843) 555-5577', 'company' => 'Harborview Boutique', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29412', 'address' => '850 Folly Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Primary suite — Lowcountry Homes', 'service_type' => 'concept', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 8400],
            ['customer' => 1, 'title' => 'Open plan — Mt Pleasant Reno', 'service_type' => 'planning', 'status' => 'in_progress', 'sq_ft' => 680, 'quoted_amount' => 5200],
            ['customer' => 2, 'title' => 'Lobby FF&E — Summerville Inn', 'service_type' => 'ffe', 'status' => 'quoted', 'sq_ft' => 1100, 'quoted_amount' => 18600],
            ['customer' => 3, 'title' => 'Lighting plan — Chen residence', 'service_type' => 'lighting', 'status' => 'completed', 'sq_ft' => 310, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Install day — Harborview Boutique', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 900, 'quoted_amount' => 4800, 'final_amount' => 4800],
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
                    'notes' => 'Seeded demo job for Lumenform ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Site measure — Lowcountry Homes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install kickoff — Harborview Boutique'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Concepts That Survive Procurement',
                'excerpt' => 'Boards need SKUs.',
                'cover' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenform links every hero piece to a vendor line so budgets do not drift mid-PO.",
            ],
            [
                'title' => 'Install Days Without Mystery Boxes',
                'excerpt' => 'Receiving is a job step.',
                'cover' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule assembly and punch lists so clients are not opening freight alone.",
            ],
            [
                'title' => 'Lighting Plans Electricians Can Build',
                'excerpt' => 'Zones beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fixture schedules ship with dimming notes before rough-in.",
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
            ['category' => 'issues', 'title' => 'Lead time slips past install window', 'body' => "1. Flag vendor on PO.
2. Offer alternate SKU.
3. Reschedule install.
4. Update client invoice notes."],
            ['category' => 'issues', 'title' => 'Sample kit incomplete at meeting', 'body' => "Pull reserve samples, log missing SKUs, ship overnight, attach photos."],
            ['category' => 'guides', 'title' => 'Preparing for a Lumenform consult', 'body' => "1. Share floor plans.
2. List must-keep pieces.
3. Set budget bands.
4. Note humidity/light constraints."],
            ['category' => 'guides', 'title' => 'From concept to install', 'body' => "Measure.
Concept.
Plan.
Samples.
PO.
Receive.
Install.
Punch."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add design clients.
2. Create a room project.
3. Schedule site visits.
4. Track samples and FF&E.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: projects, inventory, invoices, scheduling.
Staff: site notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sample kit inventory shows zero', 'body' => "Return kits after meetings. Adjust after count. Check open projects holding samples."],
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
