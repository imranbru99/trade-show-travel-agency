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
                'phone' => '(702) 555-2503',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@aislerun.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(702) 555-2503',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shows@aislerun.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(702) 555-2503',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Aislerun Trade Travel',
            'company_phone' => '(702) 555-2503',
            'company_email' => 'hello@aislerun.example',
            'whatsapp' => '17025552503',
            'service_area' => 'Las Vegas Strip, convention corridors & US trade-show travel lanes',
            'tax_rate' => '8.38',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Booth Brief', 'sku' => 'AR-BRIEF', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Freight Match Desk', 'sku' => 'AR-FREIGHT', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Lodging Stack', 'sku' => 'AR-LODGE', 'category' => 'service', 'unit_cost' => 46, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'AR-KIT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Aisle Logistics', 'sku' => 'AR-AISLE', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Scanner Credit Pack', 'sku' => 'AR-SCAN', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'VIP Booth Host Add-On', 'sku' => 'AR-PRIV', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Show-Week Support Day', 'sku' => 'AR-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(702) 555-3501', 'company' => null, 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89109', 'address' => '3770 Las Vegas Blvd S'],
            ['name' => 'Evan Brooks', 'email' => 'evan@stripclub.example', 'phone' => '(702) 555-3510', 'company' => 'Strip Club Exhibitors', 'city' => 'Henderson', 'state' => 'NV', 'zip' => '89014', 'address' => '150 N Stephanie St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@desertserve.example', 'phone' => '(702) 555-3599', 'company' => 'Desert Serve Collective', 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89119', 'address' => '3150 Paradise Rd'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(702) 555-3188', 'company' => null, 'city' => 'North Las Vegas', 'state' => 'NV', 'zip' => '89030', 'address' => '2200 Civic Center Dr'],
            ['name' => 'Avery Ng', 'email' => 'avery@aislerunnet.example', 'phone' => '(702) 555-3177', 'company' => 'Aislerun Network', 'city' => 'Las Vegas', 'state' => 'NV', 'zip' => '89103', 'address' => '3300 S Decatur Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 340],
            ['customer' => 1, 'title' => 'Freight - Strip Club', 'service_type' => 'freight', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'Lodge - Desert Serve', 'service_type' => 'lodge', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Aisle - Aislerun Net', 'service_type' => 'aisle', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 260, 'final_amount' => 260],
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
                    'notes' => 'Seeded demo job for Aislerun ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.38/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.38/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.38/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Freight - Strip Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'freight',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Booth Briefs Need Freight Windows on Day One',
                'excerpt' => 'A vague hall map creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1492725764893-90b379c2b6e0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Aislerun keeps lodging holds and kit counts on one Las Vegas board.",
            ],
            [
                'title' => 'Lodging Stacks Fail Without Backup Hotels',
                'excerpt' => 'A block alone is not a show plan.',
                'cover' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lodging jobs attach map notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose scanner counts.',
                'cover' => 'https://images.unsplash.com/photo-1510798831973-493206d7f864?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per show.",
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
            ['category' => 'issues', 'title' => 'Freight cancelled after lodging locked', 'body' => "Open the freight desk, hold lodging, then update the show with alternate docks."],
            ['category' => 'issues', 'title' => 'Scanner kit short mid-show', 'body' => "Pull the kit board, reissue kit notes, then confirm with the aisle desk."],
            ['category' => 'guides', 'title' => 'First trade-show travel brief checklist', 'body' => "1. List dates and hall.
2. Note booth size.
3. Share freight windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last aisle sweep', 'body' => "Brief.
Freight match.
Lodging stack.
Kit routing.
Aisle logistics.
Show-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add exhibitors.
2. Create trade shows.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: shows, inventory, invoices, scheduling.
Staff: booking status and exhibitor updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-show', 'body' => "Reconcile issued packs against open shows, restock, and pause add-ons until counts match."],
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
