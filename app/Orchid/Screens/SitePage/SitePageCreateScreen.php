<?php

namespace App\Orchid\Screens\SitePage;

use App\Models\SitePage;
use App\Orchid\Layouts\SitePage\SitePageEditFields;
use Illuminate\Http\Request;
use Orchid\Screen\Screen;

class SitePageCreateScreen extends Screen
{
    public function query(): iterable
    {
        return [];
    }

    public function name(): ?string
    {
        return 'Создание документа';
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        return [
            SitePageEditFields::class,
        ];
    }

    public function save_info(Request $request)
    {
        $new_page = SitePage::create($request->get('site_page'));

        return redirect()->route('platform.site_pages_edit', $new_page);
    }
}
