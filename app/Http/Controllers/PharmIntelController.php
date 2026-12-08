<?php

namespace App\Http\Controllers;

use App\Support\PharmIntel;
use Illuminate\View\View;

/**
 * PharmIntel, the website-growth dashboard shown in the preview's Website tab.
 */
class PharmIntelController extends Controller
{
    public function seoHealth(): View
    {
        return view('pharmintel.seo-health', [
            'active' => 'seo-health',
            'sites' => PharmIntel::sites(),
            'pillars' => PharmIntel::pillars(),
            'services' => PharmIntel::services(),
            'rankings' => PharmIntel::rankings(),
            'modes' => PharmIntel::publishModes(),
            'findings' => PharmIntel::findings(),
        ]);
    }

    /**
     * The AI rewrite of one service page, its compliance checks and the
     * pharmacist sign-off.
     */
    public function service(): View
    {
        return view('pharmintel.service', [
            'active' => 'service',
            'checks' => PharmIntel::complianceChecks(),
        ]);
    }

    public function social(): View
    {
        return view('pharmintel.social', [
            'active' => 'social',
            'platforms' => PharmIntel::socialPlatforms(),
            'formats' => PharmIntel::postFormats(),
            'week' => PharmIntel::socialWeek(),
        ]);
    }

    /**
     * Diary-driven promotion: free slots get pushed, full services paused.
     */
    public function bookings(): View
    {
        return view('pharmintel.bookings', [
            'active' => 'bookings',
            'kpis' => PharmIntel::bookingKpis(),
            'slots' => PharmIntel::freeSlots(),
            'rules' => PharmIntel::promotionRules(),
            'funnel' => PharmIntel::bookingFunnel(),
            'channels' => PharmIntel::bookingChannels(),
            'ads' => PharmIntel::adCampaigns(),
        ]);
    }

    public function blog(): View
    {
        return view('pharmintel.blog', [
            'active' => 'blog',
            'pipeline' => PharmIntel::blogPipeline(),
            'ideas' => PharmIntel::blogIdeas(),
            'seoChecks' => PharmIntel::blogSeoChecks(),
            'complianceChecks' => PharmIntel::blogComplianceChecks(),
        ]);
    }

    /**
     * Consented email and SMS, the website chat assistant and local pages.
     */
    public function campaigns(): View
    {
        return view('pharmintel.campaigns', [
            'active' => 'campaigns',
            'campaigns' => PharmIntel::campaigns(),
            'chatModes' => PharmIntel::chatModes(),
            'localPages' => PharmIntel::localPages(),
        ]);
    }

    public function compliance(): View
    {
        return view('pharmintel.compliance', [
            'active' => 'compliance',
            'alerts' => PharmIntel::regulationAlerts(),
            'trackers' => PharmIntel::trackers(),
            'a11y' => PharmIntel::accessibilityIssues(),
            'aiRules' => PharmIntel::aiMediaRules(),
            'pack' => PharmIntel::evidencePack(),
        ]);
    }

    public function listings(): View
    {
        return view('pharmintel.listings', [
            'active' => 'listings',
            'listings' => PharmIntel::listings(),
            'reviews' => PharmIntel::reviews(),
            'people' => PharmIntel::pharmacists(),
            'languages' => PharmIntel::languages(),
        ]);
    }

    public function group(): View
    {
        return view('pharmintel.group', [
            'active' => 'group',
            'steps' => PharmIntel::onboardingSteps(),
            'branches' => PharmIntel::branchLeague(),
            'benchmarks' => PharmIntel::benchmarks(),
            'clients' => PharmIntel::agencyClients(),
            'plans' => PharmIntel::plans(),
        ]);
    }
}
