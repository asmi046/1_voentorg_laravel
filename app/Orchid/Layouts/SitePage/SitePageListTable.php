<?php

namespace App\Orchid\Layouts\SitePage;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class SitePageListTable extends Table
{
    protected $target = 'site_pages';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'id')->width('5%'),
            TD::make('title', 'Название')->width('30%'),
            TD::make('anchor', 'Анкор в подвале')->width('20%'),
            TD::make('slug', 'Ссылка')->render(
                fn ($element) => "<a href='".route('site_page', $element->slug)."' target='_blank'>/policy/{$element->slug}</a>"
            )->width('20%'),
            TD::make('published', 'Опубликован')->render(
                fn ($element) => $element->published ? 'Да' : 'Нет'
            )->width('10%'),
            TD::make('sort', 'Сортировка')->width('10%'),

            TD::make(__('Actions'))
                ->align(TD::ALIGN_CENTER)
                ->width('5%')
                ->render(fn ($element) => DropDown::make()
                    ->icon('chat-right-dots')
                    ->list([

                        Link::make('Редактировать')
                            ->route('platform.site_pages_edit', $element->id)
                            ->icon('pencil'),

                        Button::make('Удалить')
                            ->icon('trash')
                            ->confirm(__('Данная запись будет удалена навсегда! Вы согласны?'))
                            ->method('delete_field', ['id' => $element->id]),
                    ])),
        ];
    }
}
