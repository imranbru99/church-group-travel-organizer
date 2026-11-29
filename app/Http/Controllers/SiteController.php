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

        return back()->with('success', 'Thanks! Harborlight will follow up within one business day.');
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
            'church-trip-brief' => [
                'title' => 'Church Trip Brief',
                'summary' => 'Ministry goals, headcount, and dates.',
                'body' => 'Harborlight stores team roles and the first lodging hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1511632765486-a01980e36a4b?auto=format&fit=crop&w=1600&q=80',
            ],
            'mission-team-desk' => [
                'title' => 'Mission Team Desk',
                'summary' => 'Roles, training, and packing lists.',
                'body' => 'Mission jobs publish passport windows and partner contacts.',
                'image' => 'https://images.unsplash.com/photo-1491438590914-bc09fcaaf77a?auto=format&fit=crop&w=1600&q=80',
            ],
            'pilgrimage-itinerary' => [
                'title' => 'Pilgrimage Itinerary',
                'summary' => 'Day plans with worship blocks.',
                'body' => 'Pilgrimage jobs attach site visits and rest windows.',
                'image' => 'https://images.unsplash.com/photo-1523580494860-6f39aa4ce004?auto=format&fit=crop&w=1600&q=80',
            ],
            'choir-youth-retreat' => [
                'title' => 'Choir & Youth Retreat',
                'summary' => 'Retreat venues and schedules.',
                'body' => 'Retreat jobs store rooming maps and activity caps.',
                'image' => 'https://images.unsplash.com/photo-1436077157661-51d4a7e27c4c?auto=format&fit=crop&w=1600&q=80',
            ],
            'lodging-transport-block' => [
                'title' => 'Lodging & Transport Block',
                'summary' => 'Hotel and coach holds.',
                'body' => 'Lodging jobs publish deposits and release dates.',
                'image' => 'https://images.unsplash.com/photo-1517457376314-46e448be5014?auto=format&fit=crop&w=1600&q=80',
            ],
            'trip-week-support' => [
                'title' => 'Trip-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1478144599472-951c253f7333?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
