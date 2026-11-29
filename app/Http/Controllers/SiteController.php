<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Peakledger will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'comprehensive-executive-physical' => [
                'title' => 'Comprehensive Executive Physical',
                'summary' => 'Full-day station itinerary with physician review.',
                'body' => 'Peakledger logs station completion on the exam job.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'advanced-cardiometabolic-labs' => [
                'title' => 'Advanced Cardiometabolic Labs',
                'summary' => 'Extended panels with fasting windows.',
                'body' => 'Lab jobs attach draw ETAs and kit decrements.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'stress-test-coordination' => [
                'title' => 'Stress-Test Coordination',
                'summary' => 'Exercise or pharmacologic pathways.',
                'body' => 'Stress tests schedule recovery windows beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b871a6c2b3d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'imaging-pathway' => [
                'title' => 'Imaging Pathway',
                'summary' => 'Ultrasound or CT coordination as ordered.',
                'body' => 'Imaging jobs publish radiology ETAs on the file.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
            'travel-medicine-addon' => [
                'title' => 'Travel-Medicine Add-On',
                'summary' => 'Pre-travel vaccines and prophylaxis notes.',
                'body' => 'Travel add-ons attach destination prep beside the physical.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e630?auto=format&fit=crop&w=1600&q=80',
            ],
            'physician-summary-review' => [
                'title' => 'Physician Summary Review',
                'summary' => 'Written summary with follow-up owners.',
                'body' => 'Summary slots publish PDF delivery dates.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
