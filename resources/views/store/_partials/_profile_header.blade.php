{{-- Partial: Profile Header Ringkas Tanpa Banner & Fokus Bio Link --}}
@php
    $socialLinks = is_array($store->social_links) ? $store->social_links : [];
@endphp

<style>
    .bio-head-box {
        width: 100%; max-width: 768px; margin: 0 auto; padding: 18px 14px 12px;
    }
    .bio-id-row { display: flex; align-items: center; gap: 12px; }
    .bio-avatar {
        width: 52px; height: 52px; flex: none; border-radius: 14px; overflow: hidden;
        border: 2px solid #fff; background: #0f172a; box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }
    html.dark .bio-avatar { border-color: #1e293b; }
    .bio-avatar.is-pro { border-color: #f59e0b; }
    .bio-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .bio-id-meta { min-width: 0; flex: 1; text-align: left; }
    .bio-name {
        margin: 0; font-size: 17px; font-weight: 800; line-height: 1.2;
        display: flex; align-items: center; gap: 5px; flex-wrap: wrap;
        color: #0f172a;
    }
    html.dark .bio-name { color: #f8fafc; }
    .bio-verified {
        width: 16px; height: 16px; border-radius: 999px; background: #0ea5e9; color: #fff;
        display: inline-flex; align-items: center; justify-content: center; flex: none;
    }
    .bio-verified .material-symbols-outlined { font-size: 11px; }
    .bio-pro-tag {
        padding: 1px 6px; border-radius: 999px; background: #0f172a; color: #fbbf24;
        border: 1px solid rgba(251,191,36,.5); font-size: 9px; font-weight: 800; letter-spacing: .04em;
    }
    .bio-desc {
        margin: 3px 0 0; font-size: 12px; line-height: 1.4; color: #64748b;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    html.dark .bio-desc { color: #94a3b8; }
    .bio-socials { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-top: 10px; }
    .bio-social-btn {
        width: 28px; height: 28px; border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;
        cursor: pointer; text-decoration: none; transition: transform .15s, background .15s;
    }
    html.dark .bio-social-btn { background: #1e293b; color: #cbd5e1; border-color: #334155; }
    .bio-social-btn:hover { transform: scale(1.06); }
    .bio-social-btn .material-symbols-outlined { font-size: 15px; }
    @media (min-width: 640px) {
        .bio-head-box { padding: 22px 24px 14px; }
        .bio-avatar { width: 60px; height: 60px; border-radius: 16px; }
        .bio-name { font-size: 19px; }
        .bio-desc { font-size: 13px; }
    }
</style>

<div class="bio-head-box">
    <div class="bio-id-row">
        <div class="bio-avatar {{ $store->isPro() ? 'is-pro' : '' }}">
            @if($store->logo)
                <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($store->name) }}&background=0284c7&color=fff&size=140" alt="{{ $store->name }}">
            @endif
        </div>
        <div class="bio-id-meta">
            <h1 class="bio-name">
                <span>{{ $store->name }}</span>
                <span class="bio-verified" title="Terverifikasi">
                    <span class="material-symbols-outlined">verified</span>
                </span>
                @if($store->isPro())
                    <span class="bio-pro-tag">PRO</span>
                @endif
            </h1>
            @if(!empty($store->description))
                <p class="bio-desc">{{ $store->description }}</p>
            @endif
        </div>
    </div>

    <div class="bio-socials">
        @foreach($socialLinks as $soc)
            @php
                $socPlatform = strtolower($soc['platform'] ?? 'custom');
                $socName = $soc['name'] ?? ucfirst($socPlatform);
                $socUrl = $soc['url'] ?? '#';
            @endphp
            <a href="{{ $socUrl }}" target="_blank" rel="noopener noreferrer" title="{{ $socName }}" class="bio-social-btn">
                <x-store-social-icon :platform="$socPlatform" class="w-3.5 h-3.5" />
            </a>
        @endforeach
        @if(auth()->check() && auth()->id() === $store->user_id)
            <a href="{{ route('tenant.appearance.index') }}" class="bio-social-btn" title="Atur Tampilan" aria-label="Atur Tampilan">
                <span class="material-symbols-outlined">palette</span>
            </a>
        @endif
        <button type="button" @click="copyProfileUrl()" class="bio-social-btn" title="Bagikan Tautan Profil" aria-label="Bagikan Tautan Profil">
            <span class="material-symbols-outlined" x-text="copiedLink ? 'check' : 'share'">share</span>
        </button>
    </div>
</div>
