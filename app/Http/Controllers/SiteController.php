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

        return back()->with('success', 'Thanks! Crumbtail will follow up within one business day.');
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
            'dog-cookies' => [
                'title' => 'Dog Cookie Assortment',
                'summary' => 'Fresh-baked dog cookies with rotating seasonal flavors.',
                'body' => 'Crumbtail bakes small batches with pet-safe sweeteners and posts allergen notes on every tray label.',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80',
            ],
            'cat-treats' => [
                'title' => 'Cat Treat Bites',
                'summary' => 'Soft and crunchy cat treats sized for training rewards.',
                'body' => 'Cat recipes stay simple — clear proteins and no filler mystery blends.',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-cake' => [
                'title' => 'Custom Celebration Cake',
                'summary' => 'Pupcakes and sheet cakes for birthdays and adoption days.',
                'body' => 'Custom cakes include frosting color options and a confirmed pickup window on the order record.',
                'image' => 'https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'subscription-box' => [
                'title' => 'Monthly Treat Box',
                'summary' => 'Rotating treat boxes delivered or held for Pearl Street pickup.',
                'body' => 'Subscriptions keep batch planning predictable so regulars get variety without kitchen chaos.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-tray' => [
                'title' => 'Wholesale Bakery Tray',
                'summary' => 'Cafe and boutique wholesale trays with shelf-life guidance.',
                'body' => 'Wholesale partners get lot labels and reorder reminders tied to inventory.',
                'image' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'party-catering' => [
                'title' => 'Party Catering Pack',
                'summary' => 'Treat platters for dog parties and fundraiser tables.',
                'body' => 'Party packs include setup notes so hosts know serving sizes per guest count.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
