@extends('layouts.store')

@section('title', $store->name . ' — Profile & Portofolio')
@section('meta_description', Str::limit(strip_tags($store->description ?: 'Kunjungi profil resmi ' . $store->name), 160))
@section('canonical_url', url('/' . $store->slug))

{{-- Hilangkan top navbar (pencarian, icon shop, avatar profile) dan footer marketplace pada mode BioLink --}}
@section('hide_store_navbar', true)
@section('hide_store_footer', true)
@section('hide_floating_chat', true)

@section('content')
<div class="min-h-screen bg-[#f8fafc] dark:bg-[#0d1117] text-slate-900 dark:text-slate-100 flex flex-col"
     x-data="{
         isFollowing: {{ $isFollowing ? 'true' : 'false' }},
         followersCount: {{ $store->followers()->count() }},
         copiedLink: false,
         copyProfileUrl() {
             if (navigator.share) {
                 navigator.share({
                     title: '{{ addslashes($store->name) }}',
                     text: '{{ addslashes(Str::limit(strip_tags($store->description ?: 'Kunjungi profil resmi ' . $store->name), 100)) }}',
                     url: window.location.href
                 }).catch(() => {});
             } else {
                 navigator.clipboard.writeText(window.location.href);
                 this.copiedLink = true;
                 setTimeout(() => this.copiedLink = false, 2500);
             }
         },
         toggleFollow() {
             @auth
             fetch('{{ route('store.follow', $store->id) }}', {
                 method: 'POST',
                 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
             }).then(r => r.json()).then(data => {
                 if (!data) return;
                 this.isFollowing = data.following;
                 if (data.followers_count !== undefined) {
                     this.followersCount = data.followers_count;
                 } else {
                     this.followersCount = this.isFollowing ? this.followersCount + 1 : Math.max(0, this.followersCount - 1);
                 }
             });
             @else window.location.href = '{{ route('login') }}?redirect=' + encodeURIComponent(window.location.href); @endauth
         }
     }">

    {{-- 1. Full-Bleed Profile Header (Banner edge-to-edge nembus ke status bar HP, proporsional, tanpa border radius kaku) --}}
    @include('store._partials._profile_header')

    {{-- 2. Bio Links & Showcase Container --}}
    <div class="w-full max-w-xl md:max-w-2xl lg:max-w-3xl mx-auto px-3.5 sm:px-6 pb-12 flex-1">
        @include('store._partials._profile_links', ['isSidebar' => false])

        @if((!auth()->check() || auth()->id() !== $store->user_id) || isset($myAffiliateLink))
            <div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;margin-top:20px;">
                @if(!auth()->check() || auth()->id() !== $store->user_id)
                    <button type="button"
                            @click="@auth window.dispatchEvent(new CustomEvent('open-chat-with-store', { detail: { store_id: {{ $store->id }}, store_name: '{{ addslashes($store->name) }}', store_slug: '{{ $store->slug }}', store_logo: '{{ $store->logo ? asset('storage/' . $store->logo) : '' }}' } })) @else window.location.href = '{{ route('login') }}' @endauth"
                            style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid rgba(148,163,184,.3);background:rgba(148,163,184,.1);color:inherit;cursor:pointer;">
                        <span class="material-symbols-outlined" style="font-size:15px;">chat</span>
                        <span>Chat</span>
                    </button>
                    <button type="button" @click="toggleFollow()"
                            style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid rgba(148,163,184,.3);background:rgba(148,163,184,.1);color:inherit;cursor:pointer;">
                        <span class="material-symbols-outlined" style="font-size:15px;" x-text="isFollowing ? 'check' : 'person_add'">person_add</span>
                        <span x-text="isFollowing ? 'Mengikuti' : 'Ikuti'">Ikuti</span>
                    </button>
                @endif
                @if(isset($myAffiliateLink))
                    <div x-data="{ copied: false }" style="display:inline-flex;">
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $myAffiliateLink }}'); copied = true; setTimeout(() => copied = false, 2500)"
                                style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:700;border:1px solid rgba(16,185,129,.4);background:rgba(16,185,129,.12);color:#10b981;cursor:pointer;">
                            <span class="material-symbols-outlined" style="font-size:15px;" x-text="copied ? 'check_circle' : 'attach_money'">attach_money</span>
                            <span x-text="copied ? 'Link Disalin!' : 'Afiliasi ({{ (float)($store->default_affiliate_commission ?? 10) }}%)'">Link Afiliasi</span>
                        </button>
                    </div>
                @endif
            </div>
        @endif

        {{-- Minimal Footer Bebas AI Slop --}}
        <div class="text-center pt-10 pb-6 text-[11px] text-slate-400 dark:text-slate-600 font-medium">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors inline-flex items-center gap-1 font-semibold">
                <span>Ditenagai oleh {{ config('app.name', 'Rhantech') }}</span>
            </a>
        </div>
    </div>
</div>
@endsection
