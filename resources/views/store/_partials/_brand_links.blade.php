{{-- Tautan Bio Link (mode Hybrid): tampil penuh mengikuti desain editor (/dashboard/appearance) di HP & Desktop --}}
<div class="bp-links-wrap">
    <p class="bp-links-label">Tombol Bio Link</p>
    <div class="bp-links">
        @foreach($profileLinks as $link)
            @php
                $rawUrl = !empty($link['url']) ? $link['url'] : '#';
                $linkSlug = $link['slug'] ?? ($link['id'] ?? (!empty($link['title']) ? \Illuminate\Support\Str::slug($link['title']) : 'item-' . ($loop->index + 1)));
                $linkUrl = (!empty($rawUrl) && $rawUrl !== '#')
                    ? $rawUrl
                    : route('store.link_detail', ['slug' => $store->slug, 'linkId' => $linkSlug]);
                $isExternal = str_starts_with($linkUrl, 'http');
                $color = !empty($link['color']) ? $link['color'] : 'var(--brand)';
                $layout = $link['layout'] ?? 'list';
                $actionLabel = !empty($link['action_label']) ? $link['action_label'] : 'Buka Tautan';
            @endphp

            @if($layout === 'grid')
                <a href="{{ $linkUrl }}" class="bp-link-card bp-link-grid" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    <div class="bp-link-media bp-link-media-sq">
                        @if(!empty($link['image']))
                            <img src="{{ $link['image'] }}" alt="{{ $link['title'] ?? '' }}" loading="lazy">
                        @else
                            <div class="bp-link-grad" style="background: linear-gradient(135deg, {{ $color }}, {{ $color }}cc);">
                                <span class="material-symbols-outlined">{{ $link['icon'] ?? 'link' }}</span>
                            </div>
                        @endif
                        @if(!empty($link['badge']))
                            <span class="bp-link-badge-dark">{{ $link['badge'] }}</span>
                        @endif
                    </div>
                    <div class="bp-link-card-body">
                        <span class="bp-link-card-title">{{ $link['title'] ?? 'Tautan' }}</span>
                        @if(!empty($link['subtitle']))
                            <span class="bp-link-card-sub" style="color: {{ $color }};">{{ $link['subtitle'] }}</span>
                        @endif
                        @if(!empty($link['description']))
                            <span class="bp-link-card-desc">{{ $link['description'] }}</span>
                        @endif
                    </div>
                </a>
            @elseif($layout === 'card')
                <a href="{{ $linkUrl }}" class="bp-link-card bp-link-fullcard" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    <div class="bp-link-media bp-link-media-wide">
                        @if(!empty($link['image']))
                            <img src="{{ $link['image'] }}" alt="{{ $link['title'] ?? '' }}" loading="lazy">
                        @else
                            <div class="bp-link-grad" style="background: linear-gradient(135deg, {{ $color }}, {{ $color }}cc);">
                                <span class="material-symbols-outlined">{{ $link['icon'] ?? 'link' }}</span>
                            </div>
                        @endif
                        @if(!empty($link['badge']))
                            <span class="bp-link-badge-dark">{{ $link['badge'] }}</span>
                        @endif
                    </div>
                    <div class="bp-link-card-body">
                        <span class="bp-link-card-title">{{ $link['title'] ?? 'Tautan' }}</span>
                        @if(!empty($link['subtitle']))
                            <span class="bp-link-card-sub" style="color: {{ $color }};">{{ $link['subtitle'] }}</span>
                        @endif
                        @if(!empty($link['description']))
                            <span class="bp-link-card-desc">{{ $link['description'] }}</span>
                        @endif
                        <span class="bp-link-cta" style="background: {{ $color }};">
                            <span>{{ $actionLabel }}</span>
                            <i class="ph ph-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @else
                <a href="{{ $linkUrl }}" class="bp-link" style="background: {{ $color }};" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif>
                    @if(!empty($link['badge']))
                        <span class="bp-link-badge">{{ $link['badge'] }}</span>
                    @endif
                    <span class="bp-link-tile">
                        @if(!empty($link['image']))
                            <img src="{{ $link['image'] }}" alt="{{ $link['title'] ?? '' }}" loading="lazy">
                        @else
                            <span class="material-symbols-outlined">{{ $link['icon'] ?? 'link' }}</span>
                        @endif
                    </span>
                    <span class="bp-link-text">
                        <span class="bp-link-title">{{ $link['title'] ?? 'Tautan' }}</span>
                        @if(!empty($link['subtitle']))
                            <span class="bp-link-sub">{{ $link['subtitle'] }}</span>
                        @endif
                        @if(!empty($link['description']))
                            <span class="bp-link-desc">{{ $link['description'] }}</span>
                        @endif
                    </span>
                    <i class="ph ph-arrow-right bp-link-go"></i>
                </a>
            @endif
        @endforeach
    </div>
</div>
