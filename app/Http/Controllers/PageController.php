<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function delivery(): View
    {
        return view('pages.about-delivery');
    }

    public function privacyTerms(): View
    {
        return view('pages.privacy-terms');
    }
}
