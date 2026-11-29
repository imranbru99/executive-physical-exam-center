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
                'phone' => '(617) 555-0954',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@peakledger.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0954',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@peakledger.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0954',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Peakledger Executive Health',
            'company_phone' => '(617) 555-0954',
            'company_email' => 'hello@peakledger.example',
            'whatsapp' => '16175550954',
            'service_area' => 'Boston, Cambridge, Newton & Metro West',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Comprehensive Executive Physical', 'sku' => 'PL-COMP', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Advanced Cardiometabolic Labs', 'sku' => 'PL-LAB', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Stress-Test Coordination', 'sku' => 'PL-STR', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 1100, 'stock_qty' => 999],
            ['name' => 'Imaging Pathway', 'sku' => 'PL-IMG', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1600, 'stock_qty' => 999],
            ['name' => 'Travel-Medicine Add-On', 'sku' => 'PL-TRV', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Physician Summary Review', 'sku' => 'PL-SUM', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Executive Lab Kit', 'sku' => 'PL-KIT', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Itinerary Prep Pack', 'sku' => 'PL-PREP', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helena Croft', 'email' => 'helena@example.com', 'phone' => '(617) 555-7501', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02199', 'address' => '800 Boylston St'],
            ['name' => 'Victor Lang', 'email' => 'victor@harborboard.example', 'phone' => '(617) 555-7510', 'company' => 'Harbor Board Partners', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02110', 'address' => '100 Federal St'],
            ['name' => 'Amelia Kwon', 'email' => 'ops@cambridgebio.org', 'phone' => '(617) 555-7599', 'company' => 'Cambridge Bio Leadership', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '1 Broadway'],
            ['name' => 'Noah Berger', 'email' => 'noah.berger@example.com', 'phone' => '(617) 555-4188', 'company' => null, 'city' => 'Newton', 'state' => 'MA', 'zip' => '02458', 'address' => '300 Washington St'],
            ['name' => 'Clara Moss', 'email' => 'clara@metrowestexec.example', 'phone' => '(781) 555-4177', 'company' => 'Metro West Executive Network', 'city' => 'Waltham', 'state' => 'MA', 'zip' => '02451', 'address' => '200 Fifth Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-day physical — Croft', 'service_type' => 'comprehensive', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Labs + stress — Harbor Board', 'service_type' => 'labs', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1990],
            ['customer' => 2, 'title' => 'Imaging pathway — Cambridge Bio', 'service_type' => 'imaging', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 1600],
            ['customer' => 3, 'title' => 'Travel add-on — Berger', 'service_type' => 'travel', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
            ['customer' => 4, 'title' => 'Summary review — Metro West', 'service_type' => 'summary', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 680, 'final_amount' => 680],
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
                    'notes' => 'Seeded demo job for Peakledger ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Executive day check-in — Croft'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lab draw — Harbor Board'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Full-Day Itineraries Beat Piecemeal Exams',
                'excerpt' => 'Station clocks prevent lost afternoons.',
                'cover' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1200&q=80',
                'body' => "Peakledger stores prep and station notes on the exam job.",
            ],
            [
                'title' => 'Advanced Labs Without Surprise Fasting Fails',
                'excerpt' => 'Cardiometabolic panels need honest windows.',
                'cover' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach fasting instructions beside the itinerary.",
            ],
            [
                'title' => 'Physician Summaries Boards Can Act On',
                'excerpt' => 'Follow-up owners belong on the PDF.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Summary slots publish delivery dates next to invoices.",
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
            ['category' => 'issues', 'title' => 'Executive arrives non-fasting for advanced labs', 'body' => "1. Pause draw.
2. Confirm ordered panel.
3. Reschedule AM if needed.
4. Note on exam job."],
            ['category' => 'issues', 'title' => 'Imaging ETA slipped past summary slot', 'body' => "Move summary, notify assistant, update itinerary board."],
            ['category' => 'guides', 'title' => 'First executive physical checklist', 'body' => "1. Confirm fasting.
2. Bring medication list.
3. Bring prior imaging.
4. Block a full day."],
            ['category' => 'guides', 'title' => 'From booking to physician summary', 'body' => "Booking.
Prep.
Stations.
Labs/imaging.
Physician review.
Summary PDF.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add executives/companies.
2. Create physical jobs.
3. Schedule itineraries.
4. Track kits and prep packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: physicals, inventory, invoices, scheduling.
Staff: concierge status updates."],
            ['category' => 'troubleshoot', 'title' => 'Summary marked done but PDF missing', 'body' => "Confirm physician sign-off and attach PDF on the exam job before closing."],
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
