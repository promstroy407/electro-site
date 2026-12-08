@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Service> $directions */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Service> $filterDirections — только направления, где есть объекты */
    /** @var \App\Models\Service|null $active */
    /** @var \Illuminate\Support\Collection<int, \App\Models\Project> $projects */
    $chip = 'rounded-full border px-4 py-2 text-sm font-semibold';
@endphp
<x-layouts.site title="Наши объекты" description="Объекты, где мы работали: электромонтаж, щиты, освещение, видеонаблюдение, СКУД и СКС.">
    <section class="page-head photo-head">
        <div class="wrap">
            <nav class="crumbs" aria-label="Путь"><a href="{{ route('home') }}">Главная</a><span>/</span><span>Объекты</span></nav>
            <h1>Наши объекты</h1>
            <p class="lead">Объекты, где мы выполнили монтаж. Выберите вид работ, чтобы увидеть похожие задачи.</p>
        </div>
    </section>
    <div class="container-site py-10">
        <nav class="flex flex-wrap gap-2" aria-label="Вид работ">
            <a href="{{ route('projects.index') }}"
               @class([$chip, 'border-accent bg-accent text-ink' => $active === null, 'border-line bg-surface hover:border-accent' => $active !== null])
               @if ($active === null) aria-current="page" @endif>Все объекты</a>
            @foreach ($filterDirections as $direction)
                @php $isActive = $active !== null && $active->is($direction); @endphp
                <a href="{{ route('projects.index', ['rabota' => $direction->slug]) }}"
                   @class([$chip, 'border-accent bg-accent text-ink' => $isActive, 'border-line bg-surface hover:border-accent' => ! $isActive])
                   @if ($isActive) aria-current="page" @endif>{{ $direction->title }}</a>
            @endforeach
        </nav>

        @if ($projects->isEmpty())
            <p class="mt-10 text-muted">
                {{ $active === null ? 'Объекты скоро появятся.' : 'По этому виду работ объектов пока нет — посмотрите все объекты или оставьте заявку.' }}
            </p>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif

        <div class="mt-12">
            <x-lead-form :directions="$directions" />
        </div>
    </div>
</x-layouts.site>
