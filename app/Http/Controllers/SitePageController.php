<?php

namespace App\Http\Controllers;

use App\Models\SitePage;

class SitePageController extends Controller
{
    public function show($slug)
    {
        $page = SitePage::published()->where('slug', $slug)->first();

        if ($page == null) {
            abort('404');
        }

        return view('site_page', ['page' => $page]);
    }
}
