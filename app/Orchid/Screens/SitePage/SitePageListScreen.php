<?php

namespace App\Orchid\Screens\SitePage;

use App\Models\SitePage;
use App\Orchid\Layouts\SitePage\SitePageListTable;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Toast;

class SitePageListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'site_pages' => SitePage::orderBy('sort')->get(),
        ];
    }

    public function name(): ?string
    {
        return 'Документы сайта';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить документ')->route('platform.site_pages_create')->type(Color::SUCCESS()),
        ];
    }

    public function layout(): iterable
    {
        return [
            SitePageListTable::class,
        ];
    }

    public function delete_field($id)
    {
        $dell_elem = SitePage::where('id', $id)->first();
        if ($dell_elem) {
            $dell_elem->delete();
            Toast::info('Запись удалена');
        } else {
            Toast::info('Ошибка при удалении');
        }
    }
}
