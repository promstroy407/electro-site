@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Service> $directions */
    /** @var list<\App\Support\Article> $articles */
    /** @var \Illuminate\Support\Collection<int, \App\Models\GalleryPhoto> $photos */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Project> $projects */
    /** @var \App\Support\SiteInfo $site */
    // Ответы на боли частников (документ «Боли частников…», 18.11).
    // Факты о чистоте, оплате, гарантии и допусках подтвердил владелец 18.11.
    // 04.12.2026: блок преимуществ и вопросы больше не повторяют друг друга.
    $perks = [
        ['Своя бригада, без посредников', 'Приезжают наши монтажники. Заказ не перепродаём другим бригадам.'],
        ['Бережно к дому', 'Мебель выносим или укрываем, мусор после себя забираем.'],
        ['Смета до начала работ', 'Все работы посчитаны заранее. Что-то новое по ходу — только после вашего согласия.'],
        ['Оплата по этапам', 'Аванс на старте, дальше по этапам, остаток — когда всё готово.'],
        ['Допуск по электробезопасности', 'У наших монтажников III–IV группа. С электричеством работают люди, которые сдавали экзамен.'],
        ['Гарантия 2 года', 'На все наши работы.'],
    ];
    $works = [
        ['Электрика под ключ', 'Новая проводка в квартире или доме: схема, щит, розетки, выключатели, свет.'],
        ['Замена старой проводки', 'Меняем алюминиевую и старую медную проводку во вторичном жилье.'],
        ['Щит и защита', 'Автоматы, УЗО и дифавтоматы, реле напряжения. Каждая линия подписана.'],
        ['Частный дом и участок', 'Ввод в дом, электрика в бане и гараже, свет на участке.'],
        ['Тёплый пол и техника', 'Отдельные линии под плиту, духовку, бойлер, кондиционер и тёплый пол.'],
        ['Видеонаблюдение и сигнализация', 'Камеры и охранная сигнализация для дома — вместе с электрикой.'],
    ];
    // 20.12.2026: мелкие работы — под запросы «электрик на дом», «вызов электрика»,
    // «установка розетки» (Вордстат, Йошкар-Ола).
    $small = [
        'замена и перенос розеток и выключателей',
        'установка люстр, светильников и подсветки',
        'замена автомата, установка УЗО и реле напряжения',
        'поиск неисправности: не работает розетка, выбивает автомат, мигает свет',
        'подключение плиты, духовки, варочной панели и бойлера',
        'розетки с заземлением на кухне и в ванной',
    ];
    $steps = [
        ['Осмотр', 'Приезжаем, смотрим квартиру или дом, обсуждаем, где нужны розетки и свет.'],
        ['Смета', 'Считаем работы и материал. Стоимость и порядок оплаты согласуем до начала.'],
        ['Черновая электрика', 'Прокладываем кабель и ставим коробки до штукатурки и плитки.'],
        ['Чистовая электрика', 'После отделки ставим розетки, выключатели, светильники, собираем щит.'],
        ['Сдача', 'Проверяем каждую линию, подписываем автоматы и отдаём вам схему щита.'],
    ];
    $faq = [
        ['Сколько стоит электрика в квартире?', 'Зависит от площади, количества розеток и светильников, от материала. Прикинуть можно в калькуляторе, точную сумму назовём после осмотра.'],
        ['Будет ли грязь?', 'Без пыли штробить не получится, но мы режем стены с пылесосом и убираем по ходу работы, а не в последний день.'],
        ['Материал покупать самим?', 'Как удобнее: работаем с вашим материалом или закупаем сами — по согласованию и с чеками.'],
        ['Наличные или перевод?', 'Как вам удобнее: наличными или безналичным расчётом.'],
        ['Беретесь за небольшие работы?', 'Да: заменить розетку, повесить люстру, поменять автомат, найти, почему выбивает свет. Позвоните или оставьте заявку — договоримся о времени.'],
        ['Где работаете?', 'В '.$site->cityIn.' и по Марий Эл. Выезд в район обсуждаем при заявке.'],
    ];
@endphp
@inject('structured', \App\Services\StructuredData::class)
@push('structured-data')
    <x-json-ld :data="$structured->breadcrumbs([['Главная', route('home')], ['Для дома', route('for-home')]])" />
    <x-json-ld :data="$structured->faq($faq)" />
@endpush
<x-layouts.site
    :title="'Электрик в '.$site->cityIn.' — электромонтаж в квартире и доме'"
    active="for-home"
    :description="'Электрик в '.$site->cityIn.': замена проводки, щит, розетки и свет, электрика под ключ в квартире и частном доме. Своя бригада, смета до начала работ, гарантия 2 года.'"
>
    <section class="band band--dark photo-head">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Для квартир и частных домов</span>
                <h1 class="h2">Электрик для квартиры и частного дома</h1>
                <p class="lead">Меняем старую проводку, собираем щиты, делаем электрику под ключ и берёмся за мелкие работы — в квартирах и частных домах в {{ $site->cityIn }} и по Марий Эл. Ниже честно о том, как это проходит и сколько стоит.</p>
            </div>
            <div class="hero__actions">
                <a class="btn btn--accent" href="{{ route('calculator') }}">Рассчитать стоимость</a>
                <a class="btn btn--ghost" href="#zayavka">Оставить заявку</a>
            </div>
        </div>
    </section>

    <section class="band band--paper" id="pochemu">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Без нервов</span>
                <h2 class="h2">Чего боятся при ремонте — и как работаем мы</h2>
            </div>
            <div class="perks perks--three">
                @foreach ($perks as [$perkTitle, $perkText])
                    <div class="perk"><h3>{{ $perkTitle }}</h3><p>{{ $perkText }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($photos->isNotEmpty())
        <section class="band band--dark" id="primery">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Примеры работ</span>
                        <h2 class="h2">Квартиры и дома, где мы делали электрику</h2>
                        <p class="lead">Фото с наших объектов в {{ $site->cityIn }}: замена проводки, щиты, свет, тёплый пол.</p>
                    </div>
                    <a class="btn btn--ghost" href="{{ route('gallery') }}">Все фото</a>
                </div>
                <x-photo-grid :photos="$photos" />
            </div>
        </section>
    @endif

    <section class="band band--white" id="raboty">
        <div class="wrap">
            <div class="section-head section-head--row">
                <div>
                    <span class="eyebrow">Работы</span>
                    <h2 class="h2">Что делаем в квартире и доме</h2>
                </div>
                <a class="btn btn--line" href="{{ route('prices.index') }}">Цены</a>
            </div>
            <div class="perks perks--three">
                @foreach ($works as [$workTitle, $workText])
                    <div class="perk"><h3>{{ $workTitle }}</h3><p>{{ $workText }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band band--paper" id="melkie">
        <div class="wrap">
            <div class="section-head section-head--row">
                <div>
                    <span class="eyebrow">Вызов электрика</span>
                    <h2 class="h2">Мелкие работы по электрике</h2>
                    <p class="lead">Не только ремонт целиком. Приедем и на одну задачу:</p>
                </div>
                <a class="btn btn--line" href="#zayavka">Вызвать электрика</a>
            </div>
            <ul class="ticks">
                @foreach ($small as $smallWork)
                    <li>{{ $smallWork }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="band band--dark" id="etapy">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Этапы</span>
                <h2 class="h2">Как проходит работа</h2>
            </div>
            <x-steps :steps="$steps" />
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section class="band band--white" id="obekty">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Объекты</span>
                        <h2 class="h2">Квартиры и дома: что сделали</h2>
                    </div>
                    <a class="btn btn--line" href="{{ route('projects.index') }}">Все объекты</a>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($articles !== [])
        <section class="band band--paper" id="stati">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Статьи</span>
                        <h2 class="h2">Полезно перед ремонтом</h2>
                    </div>
                    <a class="btn btn--line" href="{{ route('articles.index') }}">Все статьи</a>
                </div>
                <div class="posts">
                    @foreach ($articles as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="band band--white" id="voprosy">
        <div class="wrap">
            <div class="section-head"><span class="eyebrow">Вопросы</span><h2 class="h2">Частые вопросы</h2></div>
            <x-faq :items="$faq" />
        </div>
    </section>

    <section class="band band--dark" id="kontakty">
        <div class="wrap contact">
            <div>
                <span class="eyebrow">Заявка</span>
                <h2 class="h2">Расскажите о квартире или доме</h2>
                <p class="lead">Оставьте телефон — перезвоним, расспросим про квартиру или дом и договоримся, когда приехать посмотреть.</p>
                <div class="contact__list">
                    @if ($site->phone !== '')
                        <div class="contact__item"><small>Телефон</small><a href="tel:{{ $site->phoneHref() }}">{{ $site->phone }}</a></div>
                    @endif
                    @if ($site->telegram !== '')
                        <div class="contact__item"><small>Telegram</small><a href="{{ $site->telegram }}" target="_blank" rel="noopener">Написать</a></div>
                    @endif
                    @if ($site->maxChat !== '')
                        <div class="contact__item"><small>MAX</small><a href="{{ $site->maxChat }}" target="_blank" rel="noopener">Написать</a></div>
                    @endif
                </div>
            </div>
            <x-lead-form :directions="$directions" title="Заявка на электрику" />
        </div>
    </section>
</x-layouts.site>
