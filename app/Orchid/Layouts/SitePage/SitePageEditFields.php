<?php

namespace App\Orchid\Layouts\SitePage;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;

class SitePageEditFields extends Rows
{
    protected $title = 'Поля документа';

    protected function fields(): iterable
    {
        return [

            Input::make('site_page.title')
                ->title('Название документа')
                ->required()
                ->horizontal(),

            Input::make('site_page.anchor')
                ->title('Короткий анкор')
                ->help('Текст ссылки в подвале сайта. Если пусто — используется название.')
                ->horizontal(),

            Input::make('site_page.slug')
                ->title('Окончание ссылки')
                ->help('Адрес страницы: /policy/[окончание]. Оставьте пустым для автогенерации.')
                ->horizontal(),

            Quill::make('site_page.content')
                ->title('Текст документа')
                ->required()
                ->horizontal(),

            Input::make('site_page.sort')
                ->title('Сортировка')
                ->type('number')
                ->value(0)
                ->horizontal(),

            CheckBox::make('site_page.published')
                ->title('Опубликован')
                ->value(1)
                ->sendTrueOrFalse()
                ->horizontal(),

            Input::make('site_page.seo_title')
                ->title('SEO заголовок')
                ->horizontal(),

            TextArea::make('site_page.seo_description')
                ->title('SEO описание')
                ->horizontal(),

            Button::make('Сохранить')->method('save_info')->type(Color::SUCCESS()),
        ];
    }
}
