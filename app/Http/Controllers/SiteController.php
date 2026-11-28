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

        return back()->with('success', 'Thanks! Cyclehaus will follow up within one business day.');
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
            'self-serve-wash' => [
                'title' => 'Self-Serve Wash & Dry',
                'summary' => 'Card-ready washers and dryers with clear cycle pricing.',
                'body' => 'Cyclehaus keeps large and standard machines online with posted pricing so you can plan a full household reset.',
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=1600&q=80',
            ],
            'wash-dry-fold' => [
                'title' => 'Wash Dry Fold Drop-Off',
                'summary' => 'Ticketed bags washed, dried, and folded to your preference notes.',
                'body' => 'Drop-off bags include scent preferences and fold notes so returns feel like your closet, not a hotel.',
                'image' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1600&q=80',
            ],
            'comforter-specialty' => [
                'title' => 'Comforter Specialty Load',
                'summary' => 'Oversize machines for comforters, duvets, and bulky bedding.',
                'body' => 'We guide cycle choice so bulky items dry fully without scorching.',
                'image' => 'https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-linen' => [
                'title' => 'Commercial Linen Account',
                'summary' => 'Recurring turns for cafes, Airbnbs, and small clinics.',
                'body' => 'Accounts get scheduled pick windows and invoice summaries on one job record.',
                'image' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=1600&q=80',
            ],
            'soap-retail' => [
                'title' => 'Soap & Softener Retail',
                'summary' => 'HE detergent and softener packs sold at the attendant desk.',
                'body' => 'Retail SKUs stay stocked so self-serve guests are never stuck mid-cycle.',
                'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80',
            ],
            'loyalty-card' => [
                'title' => 'Loyalty Card Top-Up',
                'summary' => 'Reload laundry cards and track balance notes for regulars.',
                'body' => 'Card top-ups sync to the customer record for faster floor help.',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
