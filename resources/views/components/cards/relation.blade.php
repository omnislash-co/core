@props(['game', 'type'])

<div class="card rotate-img-on-hover row align-start align-stretch overlay-container" style="max-height: 100px;">
    @if (Str::length($game->title) > 30 || $game->japanese_title)
        <ui-tooltip>
            @if (Str::length($game->title) > 30)
                {{ $game->title }}
            @endif
            @if (Str::length($game->title) > 30 && $game->japanese_title)
                <br>
            @endif
            @if ($game->japanese_title)
                {{ $game->japanese_title }}
            @endif
        </ui-tooltip>
    @endif
    <img class="card" src="{{ Storage::url('games/icons/'.$game->icon) }}" alt="{{ $game->title }}" width="100px">
    <div class="stack grow gap-xs p-sm">
        <a href="{{ route('games.show', $game->slug) }}" class="h6 has-overlay">
            {{ Str::limit($game->title, 30, '...')  }}
        </a>
        <div class="row wrap gap-xxs">
            <span class="badge">
                @icon('tabler-calendar')
                {{ $game->initial_release_year }}
            </span>
            <span class="badge bg-warning-soft">
                @icon('tabler-link')
                @if ($type == 'parent')
                    {{ $game->pivot->relationType->inverse_name }}
                @else
                    {{ $game->pivot->relationType->name }}
                @endif
            </span>
        </div>
        @if(count($game->platforms) > 0)
            <div class="row gap-xxs">
                @foreach ($game->platforms->take($game->platforms->count() <= 4 ? 4 : 3) as $platform)
                    <span class="badge">
                        {{ $platform->acronym }}
                    </span>
                @endforeach
                @if ($game->platforms->count() > 4)
                    <span class="badge">
                        +{{ $game->platforms->count() - 3 }}
                    </span>
                @endif
            </div>
        @endif
    </div>
</div>
