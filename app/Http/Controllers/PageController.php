<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function delivery(): View
    {
        $about    = SitePage::getContent('about-us');
        $delivery = SitePage::getContent('delivery-info');

        return view('pages.about-delivery', compact('about', 'delivery'));
    }

    public function privacyTerms(): View
    {
        $privacy = SitePage::getContent('privacy-policy');
        $terms   = SitePage::getContent('terms-conditions');

        return view('pages.privacy-terms', compact('privacy', 'terms'));
    }
}
