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

        return back()->with('success', 'Thanks! Byteforge will follow up within one business day.');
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
            'bootcamp-admissions' => [
                'title' => 'Bootcamp Admissions',
                'summary' => 'Bootcamp Admissions intake with ERP tracking.',
                'body' => 'Byteforge bootcamp admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1461742473134-9a416aa8ef78?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-stack-bootcamp-tracks' => [
                'title' => 'Full-Stack Bootcamp Tracks',
                'summary' => 'Full-Stack Bootcamp Tracks intake with ERP tracking.',
                'body' => 'Byteforge full-stack bootcamp tracks desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80',
            ],
            'pair-programming-labs' => [
                'title' => 'Pair Programming Labs',
                'summary' => 'Pair Programming Labs intake with ERP tracking.',
                'body' => 'Byteforge pair programming labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1516321318783-628bcbbe84da?auto=format&fit=crop&w=1600&q=80',
            ],
            'portfolio-review-desk' => [
                'title' => 'Portfolio Review Desk',
                'summary' => 'Portfolio Review Desk intake with ERP tracking.',
                'body' => 'Byteforge portfolio review desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1600&q=80',
            ],
            'career-services-registrar' => [
                'title' => 'Career Services & Registrar',
                'summary' => 'Career Services & Registrar intake with ERP tracking.',
                'body' => 'Byteforge career services & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1504639724440-0c1bccb8ee78?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-developer-education' => [
                'title' => 'Continuing Developer Education',
                'summary' => 'Continuing Developer Education intake with ERP tracking.',
                'body' => 'Byteforge continuing developer education desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1517694786155-6b769f79e6bb?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
