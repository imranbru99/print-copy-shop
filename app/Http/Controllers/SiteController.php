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

        return back()->with('success', 'Thanks! Inkfold will follow up within one business day.');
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
            'bw-copies' => [
                'title' => 'B&W Copies',
                'summary' => 'High-volume black & white with collate options.',
                'body' => 'Inkfold stages B&W queues so packet counts match the ticket before stapling.',
                'image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80',
            ],
            'digital-color' => [
                'title' => 'Digital Color',
                'summary' => 'Short-run color with soft-proof approval.',
                'body' => 'Color jobs lock paper grade and finish notes on one ticket.',
                'image' => 'https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80',
            ],
            'spiral-binding' => [
                'title' => 'Spiral Binding',
                'summary' => 'Coil, comb, and cover sets for reports.',
                'body' => 'Binding slots reserve covers and coils before the finish bench opens.',
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80',
            ],
            'large-scan' => [
                'title' => 'Large Scan',
                'summary' => 'Flatbed and sheet-feed scans with OCR notes.',
                'body' => 'Scan tickets log DPI and file delivery so nothing sits on a USB stick.',
                'image' => 'https://images.unsplash.com/photo-1503694978374-8a2fa686963a?auto=format&fit=crop&w=1600&q=80',
            ],
            'self-serve-kiosk' => [
                'title' => 'Self-Serve Kiosk',
                'summary' => 'Walk-up print with prepaid account codes.',
                'body' => 'Kiosk jobs post to the same ERP so office accounts stay reconciled.',
                'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1600&q=80',
            ],
            'rush-packet' => [
                'title' => 'Rush Packet',
                'summary' => 'Same-day collated packets from archived files.',
                'body' => 'Rush packets pull prior tickets so reprints match the last approved set.',
                'image' => 'https://images.unsplash.com/photo-1626785774573-4b7993143464?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
