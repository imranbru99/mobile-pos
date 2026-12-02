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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Mobile POS',
                'category' => 'Retail',
                'blurb' => 'Counter, SKU, Aisle, Taxable, Priority, Channel',
                'body' => 'Northworks records Mobile POS for Mobile POS in Colombo.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Mobile POS',
                'category' => 'Retail',
                'blurb' => 'Shopper, Loyalty code, Visits, Last visit, Opted in, Window end',
                'body' => 'Northworks records Accounts · Mobile POS for Mobile POS in Colombo.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Northworks',
                'category' => 'Retail',
                'blurb' => 'Money record, Issued, Due, Paid, Money state, Currency',
                'body' => 'Northworks records Money · Northworks for Mobile POS in Colombo.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Colombo',
                'category' => 'Retail',
                'blurb' => 'Person, Shift, Phone, Hired, Station, Emergency contact',
                'body' => 'Northworks records Crew · Colombo for Mobile POS in Colombo.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Mobile POS',
                'category' => 'Retail',
                'blurb' => 'Supplier, Supplier SKU, Last cost, Contract until, Supply note, Currency',
                'body' => 'Northworks records Suppliers · Mobile POS for Mobile POS in Colombo.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Northworks',
                'category' => 'Retail',
                'blurb' => 'Entry, Time, Follow up, Visible to the team, Next step, Extra note',
                'body' => 'Northworks records Diary · Northworks for Mobile POS in Colombo.',
                'image' => '',
            ],
        ];
    }
}
