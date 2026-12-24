<footer class="footer">
    <div class="container">
        <div class="footer-block">

            <div class="footer-title">
                <h2>Контакты</h2>
            </div>

            @foreach ($shops as $item)
                <ul>
                    <li>
                        <strong>
                            {{ $item->name }}
                        </strong>
                    </li>
                    <li>
                        <span class="footer-address adr_b">
                            {{ $item->adress }}
                            @if (!empty($item->orientir))
                                ({{ $item->orientir }})
                            @endif

                        </span>
                    </li>
                    <li><a class="callback__phone" href="tel:+7{{ phone_format($item->phone) }}">{{ $item->phone }}</a>
                    </li>
                    @if ($item->phone_2)
                        <li><a class="callback__phone"
                                href="tel:+7{{ phone_format($item->phone_2) }}">{{ $item->phone_2 }}</a></li>
                    @endif

                    @if ($item->phone_3)
                        <li><a class="callback__phone"
                                href="tel:+7{{ phone_format($item->phone_3) }}">{{ $item->phone_3 }}</a></li>
                    @endif

                </ul>
            @endforeach

        </div>

        <div class="footer-block">
            <div class="footer-title">
                <h2>Информация</h2>
            </div>
            <ul>
                <x-smile-menu-puncts></x-smile-menu-puncts>
            </ul>
        </div>

        @if (!empty($policy_pages) && $policy_pages->count())
            <div class="footer-block">
                <div class="footer-title">
                    <h2>Документы</h2>
                </div>
                <ul>
                    @foreach ($policy_pages as $policy_page)
                        <li>
                            <a href="{{ route('site_page', $policy_page->slug) }}"
                               target="_blank">{{ $policy_page->anchor ?: $policy_page->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="footer-block">
            <div class="footer-title">
                <h2>Мы в соцсетях</h2>
            </div>
            <x-social-icon></x-social-icon>

            <div class="footer-title">
                <h2>Юридическая информация</h2>
            </div>
            <p>ИП Коллесников Ю.П.</p>
            <p>ИНН: 461100006342</p>
            <p>ОГРНИП: 311463226400032</p>
        </div>

    </div>
</footer>
