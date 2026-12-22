@php($chatLinks = $site->chatLinks())
@if ($chatLinks !== [] || $site->socialLinks() !== [])
    <div class="messengers">
        @foreach ([...$chatLinks, ...$site->socialLinks()] as $link)
            <a class="btn btn--ghost" href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }}</a>
        @endforeach
    </div>
@endif
