<?php

namespace App\Orchid\Screens\SitePage;

use App\Models\SitePage;
use App\Orchid\Layouts\SitePage\SitePageEditFields;
use Illuminate\Http\Request;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

class SitePageEditScreen extends Screen
{
    public $site_page;

    public function query($id): iterable
    {
        return [
            'site_page' => SitePage::where('id', $id)->firstOrFail(),
        ];
    }

    public function name(): ?string
    {
        return 'Редактирование документа: '.$this->site_page->title;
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
        $this->site_page->fill($request->get('site_page'))->save();

        Toast::info('Запись сохранена');
    }
}
