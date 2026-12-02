<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\LgosComponent;
use App\Models\PortfolioProject;
use App\Models\TransparencyReport;
use App\Models\MediaStory;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Participation;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Modul Tentang Kami
        $totalTeamMembersCount = TeamMember::where('status', 'active')->count();
        $totalLgosCount = LgosComponent::count();
        $totalPortfolioCount = PortfolioProject::count();
        $totalTransparencyCount = TransparencyReport::count();

        // 2. Modul Literasi & Pengetahuan
        $mediaStoriesCount = MediaStory::count();
        $totalArticlesCount = Article::count();

        $articleViewsByPage = ArticleCategory::withCount('articles')
            ->withSum('articles', 'views_count')
            ->get()
            ->map(fn ($cat) => [
                'name' => $cat->category_name,
                'slug' => $cat->slug,
                'views' => (int) ($cat->articles_sum_views_count ?? 0),
                'articles' => (int) $cat->articles_count,
            ])
            ->sortByDesc('views')
            ->values();

        $countsBySlug = $articleViewsByPage->pluck('articles', 'slug');
        $newsCount = $countsBySlug['news-features'] ?? 0;
        $researchCount = $countsBySlug['penelitian-laporan'] ?? 0;
        $policyCount = $countsBySlug['analisis-kebijakan'] ?? 0;
        $cultureCount = $countsBySlug['perspektif-budaya'] ?? 0;
        $womenCount = $countsBySlug['perspektif-perempuan'] ?? 0;
        $gisCount = $countsBySlug['data-spasial-dan-gis'] ?? 0;
        $kisahCount = $countsBySlug['kisah-perubahan'] ?? 0;
        $liputanCount = $countsBySlug['liputan-media'] ?? 0;

        // 3. Interaksi & Partisipasi
        $totalContactMessagesCount = 0;
        $unreadContactMessagesCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('contact_messages')) {
            try {
                $totalContactMessagesCount = ContactMessage::count();
                $unreadContactMessagesCount = ContactMessage::where('is_read', false)->count();
            } catch (\Throwable $e) {}
        }

        $totalParticipationsCount = 0;
        $unreadParticipationsCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('participations')) {
            try {
                $totalParticipationsCount = Participation::count();
                $unreadParticipationsCount = Participation::where('is_read', false)->count();
            } catch (\Throwable $e) {}
        }

        // 4. Hitung Total Dokumen File PDF & Media Terunggah
        $totalPdfDocsCount = TransparencyReport::whereNotNull('file_pdf_path')->count()
            + LgosComponent::whereNotNull('document_pdf_path')->count()
            + PortfolioProject::whereNotNull('document_pdf_path')->count()
            + Article::whereNotNull('attachment_pdf_path')->count();

        $recentLogs = ActivityLog::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'totalTeamMembersCount',
            'totalLgosCount',
            'totalPortfolioCount',
            'totalTransparencyCount',
            'newsCount',
            'researchCount',
            'policyCount',
            'cultureCount',
            'womenCount',
            'gisCount',
            'kisahCount',
            'liputanCount',
            'mediaStoriesCount',
            'totalArticlesCount',
            'articleViewsByPage',
            'totalContactMessagesCount',
            'unreadContactMessagesCount',
            'totalParticipationsCount',
            'unreadParticipationsCount',
            'totalPdfDocsCount',
            'recentLogs'
        ));
    }
}
