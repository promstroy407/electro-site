@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Service> $directions */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Project> $projects */
    /** @var \Illuminate\Support\Collection<int, \App\Models\GalleryPhoto> $photos */
    /** @var int $photoCount */
    /** @var list<array{place: string, count: int, cover: \App\Models\GalleryPhoto, categories: list<\App\Enums\PhotoCategory>}> $placeCards */
    /** @var list<\App\Support\Article> $articles */
    // Тексты переписаны 03–04.12.2026 по просьбе владельца: каждый факт — один
    // раз на странице, без шаблонных повторов. Только подтверждённые им факты.
    $clients = [
        ['Генподрядчикам и застройщикам', 'Закрываем участок электрики и слаботочки целиком — от лотков до подключения щитов — и подстраиваемся под ваш график.'],
        ['Производствам и складам', 'Силовые линии к оборудованию, шкафы управления, свет в цехах и на складах.'],
        ['Торговым центрам и офисам', 'Готовим помещения под арендаторов: щиты, свет, сеть, камеры и пропускная система.'],
        ['Учреждениям и управляющим компаниям', 'Школы, детские сады, больницы, жилые дома: меняем старую электрику, ставим новые щиты, тянем слаботочные сети.'],
    ];
    $steps = [
        ['Проект или ТЗ', 'Присылаете проект, техзадание или просто описание объекта. Нет проекта — разберёмся на месте.'],
        ['Осмотр и смета', 'Приезжаем, уточняем объём и считаем смету.'],
        ['Договор', 'Записываем в договор цену, сроки, график и порядок оплаты.'],
        ['Монтаж', 'Работаем по графику. Если по ходу что-то нужно изменить — сначала согласуем с вами.'],
        ['Сдача', 'Проверяем каждую линию и систему, отдаём схемы и исполнительную документацию.'],
    ];
    $faq = [
        ['Работаете на субподряде у генподрядчика?', 'Да, это основная часть наших объектов. Ведём свой участок по проекту и графику генподрядчика.'],
        ['Можно работать с нашим материалом?', 'Да. А если вам удобнее, закупим материал сами — по согласованию и с чеками.'],
        ['Вы работаете только в '.$site->cityIn.'?', 'Нет, едем туда, где объект. Как организовать дорогу и жильё для бригады, обсуждаем при расчёте.'],
        ['Как считаете цену?', 'По проекту или ведомости объёмов, а если документов нет — после осмотра. Смету присылаем до подписания договора.'],
        ['Можете работать на действующем объекте?', 'Да. Меняли электрику в действующих школах и в больнице в рабочее время, не останавливая их работу.'],
        ['Наличные или безнал?', 'Как вам удобнее: наличными или по счёту.'],
    ];
@endphp
@inject('files', \App\Services\GalleryPhotos::class)
@inject('structured', \App\Services\StructuredData::class)
@push('structured-data')
    <x-json-ld :data="$structured->faq($faq)" />
@endpush
{{-- Заголовок для поиска: услуги и город (03.12: Метрика — по услугам из поиска заходов нет). --}}
<x-layouts.site
    :title="'Электромонтаж и слаботочные системы в '.$site->cityIn"
    :description="'Электромонтаж и слаботочка на производствах, складах, в торговых центрах и учреждениях: щиты, освещение, кабельные трассы, линии до 10 кВ, СКС, видеонаблюдение, СКУД. '.$site->city.', выезд по России.'"
>
    <section class="hero">
        <div class="hero__bg" style="background-image: url('{{ asset('img/hero.jpg') }}')"></div>
        <div class="wrap hero__in">
            <span class="hero__tag"><x-line-icon name="bolt" :size="16" /> {{ $site->city }} · работаем по всей России</span>
            <h1>Электромонтаж и слаботочные системы <em>на объектах</em></h1>
            <p class="hero__text">Собираем щиты и шкафы управления, прокладываем кабельные трассы и линии до 10 кВ, монтируем освещение, сети, видеонаблюдение и контроль доступа. Своей бригадой — на строящихся и действующих объектах.</p>
            <div class="hero__actions">
                <a class="btn btn--accent" href="#zayavka">Отправить проект на расчёт</a>
                <a class="btn btn--ghost" href="{{ route('gallery') }}">Наши объекты</a>
            </div>
        </div>
        <div class="facts">
            <div class="wrap facts__in">
                <div class="fact"><b>15+ лет</b><span>в электромонтаже</span></div>
                <div class="fact"><b>До 30 человек</b><span>монтажников на объекте</span></div>
                <div class="fact"><b>2 года</b><span>гарантии на работы</span></div>
                <div class="fact"><b>Вся Россия</b><span>выезжаем на объекты</span></div>
            </div>
        </div>
    </section>

    @if ($seasonal !== null)
        <section class="season" aria-label="Сезонное предложение">
            <div class="wrap season__in">
                <div class="season__text">
                    <span class="season__tag"><x-line-icon name="bolt" :size="16" /> Сейчас сезон</span>
                    <h2 class="season__title">{{ $seasonal->title }}</h2>
                    <p>{{ $seasonal->summary }}</p>
                </div>
                <a class="btn btn--accent season__btn" href="{{ route('services.show', $seasonal->slug) }}">Подробнее и расчёт</a>
            </div>
        </section>
    @endif

    <section class="band band--paper" id="dlya-kogo">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Заказчики</span>
                <h2 class="h2">Для кого работаем</h2>
                <p class="lead">Чаще всего нас зовут сюда.</p>
            </div>
            <div class="perks perks--four">
                @foreach ($clients as [$clientTitle, $clientText])
                    <div class="perk"><h3>{{ $clientTitle }}</h3><p>{{ $clientText }}</p>@if ($loop->first) <a class="perk__link" href="{{ route('subcontract') }}">Подробнее о субподряде →</a>@endif</div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($directions->isNotEmpty())
        <section class="band band--white" id="uslugi">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">Услуги</span>
                    <h2 class="h2">Что мы делаем</h2>
                    <p class="lead">Направления работ с ценами «от». В каждом — состав работ и примеры объектов.</p>
                </div>
                <div class="cards">
                    @foreach ($directions as $direction)
                        <x-services.direction-card :direction="$direction" :limit="5" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="band band--paper" id="o-nas">
        <div class="wrap about">
            @if ($aboutVideo !== null)
                {{-- Ролик крутится сам и без звука (браузеры иначе не дают запустить),
                     звук посетитель включает кнопкой. --}}
                <figure class="about__video" data-about-video>
                    <div class="about__frame">
                        <video autoplay muted loop playsinline preload="metadata"
                            src="{{ $files->url($aboutVideo->path) }}"
                            @if ($aboutVideo->poster_path) poster="{{ $files->url($aboutVideo->poster_path) }}" @endif
                            aria-label="{{ $aboutVideo->caption }}"></video>
                        <button type="button" class="about__sound" data-sound aria-pressed="false">Включить звук</button>
                    </div>
                    <figcaption>Видео создано с помощью ИИ</figcaption>
                </figure>
            @else
                <div class="about__photo">
                    <img src="{{ asset('img/about.jpg') }}" alt="Шкаф управления оборудованием цеха, собранный нашими монтажниками" loading="lazy">
                    <div class="about__badge"><b>Наш объект:</b> шкаф управления оборудованием цеха сортировки</div>
                </div>
            @endif
            <div>
                <span class="eyebrow">О компании</span>
                <h2 class="h2">Кто мы</h2>
                <p class="lead">{{ $site->companyName }} — монтажники с опытом больше 15 лет в электрике и слаботочке, база в {{ $site->cityIn }}. В Новом Уренгое мы монтировали автоматику — от кабельных трасс до подключения приборов, так что крупные объекты и северные условия нам знакомы.</p>
                <div class="perks">
                    <div class="perk"><h3>Цена не меняется по ходу</h3><p>Смета согласована до начала, сумма записана в договоре.</p></div>
                    <div class="perk"><h3>Свои люди с допуском</h3><p>У монтажников III–IV группа по электробезопасности, у инженеров — V.</p></div>
                    <div class="perk"><h3>Силовая и слаботочка — одни руки</h3><p>Трассы для кабелей питания и для сетей прокладываем по одной схеме: камеры не ловят помех, перекладывать ничего не приходится.</p></div>
                    <div class="perk"><h3>Щит, в котором разберётся любой</h3><p>Каждая линия и каждый автомат подписаны — электрик, который придёт после нас, найдёт всё без звонка нам.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="band band--dark" id="etapy">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Этапы</span>
                <h2 class="h2">Как мы работаем</h2>
                <p class="lead">От первого письма до сдачи — пять шагов.</p>
            </div>
            <x-steps :steps="$steps" />
            <div class="steps-cta"><a class="btn btn--accent" href="#zayavka">Отправить проект на расчёт</a><span>Ответим по телефону{{ $site->telegram !== '' ? ' или в Telegram' : '' }}.</span></div>
        </div>
    </section>

    @if ($placeCards !== [])
        <section class="band band--white" id="obekty">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Наши работы</span>
                        <h2 class="h2">Объекты</h2>
                        <p class="lead">Где мы работали — по фото с каждого объекта.</p>
                    </div>
                    <a class="btn btn--line" href="{{ route('gallery') }}">Все фото ({{ $photoCount }})</a>
                </div>
                <div class="objs">
                    @foreach ($placeCards as $card)
                        <a class="obj" href="{{ route('gallery') }}#{{ rawurlencode($card['place']) }}">
                            <div class="obj__img"><img src="{{ $files->url($card['cover']->path) }}" alt="{{ $card['cover']->caption }}" loading="lazy"></div>
                            <div class="obj__body">
                                <span class="chip">{{ $card['count'] }} фото</span>
                                <h3>{{ $card['place'] }}</h3>
                                <ul class="ticks text-muted">
                                    @foreach ($card['categories'] as $category)
                                        <li>{{ $category->label() }}</li>
                                    @endforeach
                                </ul>
                                <span class="obj__more">Смотреть фото →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section class="band band--white">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div><span class="eyebrow">Портфолио</span><h2 class="h2">Наши объекты</h2></div>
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

    @if ($photos->isNotEmpty())
        <section class="band band--dark" id="foto">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Галерея</span>
                        <h2 class="h2">Реальные фото с наших объектов</h2>
                        <p class="lead">Снимали сами, без стоковых картинок: щитовые, кабельные трассы, свет в цехах.</p>
                    </div>
                    <a class="btn btn--ghost" href="{{ route('gallery') }}">Смотреть все фото ({{ $photoCount }})</a>
                </div>
                <x-photo-grid :photos="$photos" />
            </div>
        </section>
    @endif

    @if ($partners->isNotEmpty())
        <section class="band band--white" id="partnery">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div><span class="eyebrow">Партнёры</span><h2 class="h2">С кем работаем</h2></div>
                    <a class="btn btn--line" href="{{ route('partners') }}">Все партнёры</a>
                </div>
                <div class="partners">
                    @foreach ($partners as $partner)
                        <x-partner-card :partner="$partner" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="band band--paper" id="voprosy">
        <div class="wrap">
            <div class="section-head"><span class="eyebrow">Вопросы</span><h2 class="h2">Частые вопросы</h2></div>
            <x-faq :items="$faq" />
        </div>
    </section>

    @if ($articles !== [])
        <section class="band band--white" id="stati">
            <div class="wrap">
                <div class="section-head section-head--row">
                    <div>
                        <span class="eyebrow">Статьи</span>
                        <h2 class="h2">Статьи об электрике и слаботочке</h2>
                        <p class="lead">Простыми словами о безопасности, материалах и новых технологиях — чтобы вы принимали решения осознанно.</p>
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

    <section class="band band--dark" id="kontakty">
        <div class="wrap contact">
            <div>
                <span class="eyebrow">Заявка</span>
                <h2 class="h2">Рассчитаем ваш объект</h2>
                <p class="lead">Расскажите, что за объект и какие работы нужны, или пришлите проект на почту. Перезвоним, зададим пару вопросов и договоримся, когда приехать.</p>
                <div class="contact__list">
                    @if ($site->phone !== '')
                        <div class="contact__item"><small>Телефон</small><a href="tel:{{ $site->phoneHref() }}">{{ $site->phone }}</a></div>
                    @endif
                    @if ($site->email !== '')
                        <div class="contact__item"><small>Почта</small><a href="mailto:{{ $site->email }}">{{ $site->email }}</a></div>
                    @endif
                    <div class="contact__item"><small>Где мы</small><b>{{ $site->city }}, {{ $site->region }}</b></div>
                </div>
                @if ($site->telegram !== '' || $site->socialLinks() !== [])
                    <div class="messengers">
                        @if ($site->telegram !== '')
                            <a class="btn btn--ghost" href="{{ $site->telegram }}" target="_blank" rel="noopener">Написать в Telegram</a>
                        @endif
                        @foreach ($site->socialLinks() as $link)
                            <a class="btn btn--ghost" href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            <x-lead-form :directions="$directions" title="Оставить заявку" />
        </div>
    </section>
</x-layouts.site>
