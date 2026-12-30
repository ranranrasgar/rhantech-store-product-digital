{{-- Gaya halaman brand. CSS ditulis di sini karena layout toko memakai CSS hasil build. --}}
<style>
    .bp {
        --bp-bg: #f6f7f9;
        --bp-surface: #ffffff;
        --bp-line: #e6e8ec;
        --bp-ink: #0f172a;
        --bp-muted: #64748b;
        --brand-soft: color-mix(in srgb, var(--brand) 11%, var(--bp-surface));
        --brand-text: color-mix(in srgb, var(--brand) 78%, #000);
        background: var(--bp-bg);
        color: var(--bp-ink);
        min-height: 100vh;
    }
    html.dark .bp {
        --bp-bg: #0b0f17;
        --bp-surface: #131924;
        --bp-line: #252e3f;
        --bp-ink: #f1f5f9;
        --bp-muted: #94a3b8;
        --brand-soft: color-mix(in srgb, var(--brand) 22%, var(--bp-surface));
        --brand-text: color-mix(in srgb, var(--brand) 58%, #fff);
    }

    .bp-shell { max-width: 1240px; margin: 0 auto; padding: 14px 16px 32px; }

    /* Identitas ringkas horizontal: Bio Link langsung terlihat tanpa perlu scroll */
    .bp-card { position: relative; }
    .bp-id-row { display: flex; align-items: center; gap: 12px; }
    .bp-avatar {
        width: 52px; height: 52px; flex: none; border-radius: 14px; overflow: hidden; position: relative;
        border: 2px solid var(--bp-surface); background: var(--brand); color: var(--brand-ink);
        display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px;
        box-shadow: 0 3px 10px rgba(0,0,0,.1);
    }
    .bp-avatar.is-pro { outline: 2px solid #f59e0b; outline-offset: -2px; }
    .bp-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .bp-id-text { min-width: 0; flex: 1; }
    .bp-name { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; margin: 0; font-size: 18px; line-height: 1.2; font-weight: 800; letter-spacing: -0.02em; }
    .bp-name .ph-seal-check { color: var(--brand-text); font-size: 16px; }
    .bp-pro { padding: 1px 6px; border-radius: 5px; background: #0f172a; color: #fbbf24; font-size: 9px; font-weight: 800; letter-spacing: 0.04em; }
    .bp-bio {
        margin: 3px 0 0; color: var(--bp-muted); font-size: 12px; line-height: 1.4; overflow-wrap: anywhere;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }

    .bp-subbar { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
    .bp-socials { display: flex; flex-wrap: wrap; gap: 5px; }
    .bp-socials a, .bp-socials button {
        width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
        background: var(--bp-surface); border: 1px solid var(--bp-line); color: var(--bp-muted);
        cursor: pointer; text-decoration: none; font-size: 14px; transition: color .15s, border-color .15s;
    }
    .bp-socials a:hover, .bp-socials button:hover { color: var(--brand-text); border-color: var(--brand); }
    .bp-pill-group { display: flex; align-items: center; gap: 6px; margin-left: auto; }
    .bp-pill-btn {
        height: 28px; padding: 0 10px; border-radius: 999px; border: 1px solid var(--bp-line);
        background: var(--bp-surface); color: var(--bp-ink); cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 4px;
        font-size: 11px; font-weight: 700; white-space: nowrap; transition: border-color .15s, background .15s;
    }
    .bp-pill-btn:hover { border-color: var(--brand); background: var(--brand-soft); }
    .bp-pill-btn.is-active { background: var(--brand-soft); border-color: var(--brand); color: var(--brand-text); }
    .bp-pill-block { width: 100%; height: 32px; border-radius: 10px; }

    /* Tautan Bio Link: vertikal penuh berwarna sesuai editor (/dashboard/appearance) di HP & Desktop */
    .bp-links-wrap { margin-top: 12px; }
    .bp-links-label { margin: 0 0 8px; font-size: 12px; font-weight: 700; color: var(--bp-muted); }
    .bp-links { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    .bp-link {
        grid-column: span 2 / span 2; position: relative; overflow: hidden;
        padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;
        color: #fff; text-decoration: none; box-shadow: 0 1px 2px rgba(0,0,0,.08);
        transition: transform .15s, filter .15s;
    }
    .bp-link:hover { filter: brightness(1.05); transform: translateY(-1px); }
    .bp-link:active { transform: scale(0.985); }
    .bp-link-badge {
        position: absolute; top: 4px; right: 8px; padding: 1px 6px; border-radius: 999px;
        background: rgba(255,255,255,.24); color: #fff; font-size: 8px; font-weight: 800; text-transform: uppercase;
    }
    .bp-link-tile {
        width: 40px; height: 40px; flex: none; border-radius: 10px; overflow: hidden;
        background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.2); color: #fff;
        display: flex; align-items: center; justify-content: center;
    }
    .bp-link-tile img { width: 100%; height: 100%; object-fit: cover; }
    .bp-link-tile .material-symbols-outlined { font-size: 20px; }
    .bp-link-text { min-width: 0; flex: 1; text-align: left; }
    .bp-link-title { display: block; font-size: 13px; font-weight: 800; line-height: 1.25; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bp-link-sub { display: block; margin-top: 2px; font-size: 11px; font-weight: 500; color: rgba(255,255,255,.9); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bp-link-desc { display: block; margin-top: 1px; font-size: 10px; font-weight: 400; color: rgba(255,255,255,.78); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bp-link-go { flex: none; color: rgba(255,255,255,.78); font-size: 15px; }

    .bp-link-card {
        display: flex; flex-direction: column; overflow: hidden; border-radius: 8px;
        background: var(--bp-surface); border: 1px solid var(--bp-line); color: var(--bp-ink); text-decoration: none;
        transition: border-color .15s, transform .15s;
    }
    .bp-link-card:hover { border-color: var(--brand); transform: translateY(-1px); }
    .bp-link-grid { grid-column: span 1 / span 1; }
    .bp-link-fullcard { grid-column: span 2 / span 2; }
    .bp-link-media { position: relative; width: 100%; overflow: hidden; background: var(--bp-line); }
    .bp-link-media-sq { aspect-ratio: 1 / 1; }
    .bp-link-media-wide { aspect-ratio: 16 / 9; }
    .bp-link-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .bp-link-grad { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #fff; }
    .bp-link-grad .material-symbols-outlined { font-size: 28px; }
    .bp-link-badge-dark {
        position: absolute; top: 6px; left: 6px; padding: 2px 6px; border-radius: 4px;
        background: rgba(0,0,0,.65); color: #fff; font-size: 9px; font-weight: 800; text-transform: uppercase;
    }
    .bp-link-card-body { padding: 10px; display: flex; flex-direction: column; gap: 3px; }
    .bp-link-card-title { font-size: 12px; font-weight: 800; line-height: 1.3; color: var(--bp-ink); }
    .bp-link-card-sub { font-size: 11px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bp-link-card-desc { font-size: 10px; color: var(--bp-muted); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .bp-link-cta {
        margin-top: 6px; padding: 7px 10px; border-radius: 6px; color: #fff; font-size: 11px; font-weight: 700;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    }

    /* Etalase */
    .bp-main { min-width: 0; margin-top: 24px; }
    .bp-section { margin-bottom: 24px; }
    .bp-title { margin: 0 0 10px; font-size: 18px; font-weight: 800; letter-spacing: -0.01em; }
    .bp-title small { margin-left: 4px; font-size: 13px; font-weight: 600; color: var(--bp-muted); }
    .bp-vouchers { display: grid; gap: 12px; }

    .bp-tools { display: flex; gap: 8px; margin-bottom: 10px; }
    .bp-search { flex: 1; min-width: 0; position: relative; }
    .bp-search .ph { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--bp-muted); font-size: 17px; pointer-events: none; }
    .bp-search input, .bp-sort {
        width: 100%; height: 44px; border-radius: 12px; border: 1px solid var(--bp-line); background: var(--bp-surface);
        color: var(--bp-ink); font-size: 16px; box-shadow: none;
    }
    .bp-search input { padding: 0 12px 0 36px; }
    .bp-search input:focus, .bp-sort:focus { outline: 2px solid var(--brand); outline-offset: -1px; border-color: transparent; box-shadow: none; }
    .bp-sort { flex: 0 0 auto; width: auto; max-width: 42%; padding: 0 28px 0 10px; font-size: 13px; font-weight: 600; }

    .bp-chips { display: flex; gap: 6px; margin: 0 -16px 14px; padding: 0 16px; overflow-x: auto; scrollbar-width: none; }
    .bp-chips::-webkit-scrollbar { display: none; }
    .bp-chip {
        flex: none; padding: 7px 13px; border-radius: 999px; border: 1px solid var(--bp-line); background: var(--bp-surface);
        color: var(--bp-muted); font-size: 13px; font-weight: 600; text-decoration: none; white-space: nowrap;
    }
    .bp-chip.is-active { background: var(--brand); border-color: var(--brand); color: var(--brand-ink); }

    .bp-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .bp-product {
        position: relative; display: flex; flex-direction: column; overflow: hidden; border-radius: 16px; text-decoration: none;
        background: var(--bp-surface); border: 1px solid var(--bp-line); color: var(--bp-ink); transition: border-color .15s, transform .15s;
    }
    .bp-product:hover { border-color: var(--brand); }
    .bp-product:active { transform: scale(0.985); }
    .bp-thumb { position: relative; aspect-ratio: 1; background: var(--brand-soft); overflow: hidden; }
    .bp-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
    .bp-product:hover .bp-thumb img { transform: scale(1.04); }
    .bp-thumb-empty { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--brand-text); font-size: 34px; }
    .bp-off { position: absolute; top: 8px; left: 8px; padding: 2px 7px; border-radius: 7px; background: #e11d48; color: #fff; font-size: 11px; font-weight: 800; }
    .bp-info { display: flex; flex-direction: column; flex: 1; padding: 10px 11px 12px; }
    .bp-pname {
        margin: 0; font-size: 14px; line-height: 1.35; font-weight: 600;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .bp-stars { display: flex; align-items: center; gap: 3px; margin-top: 4px; font-size: 12px; color: var(--bp-muted); }
    .bp-stars .ph { color: #f59e0b; }
    .bp-price { margin-top: auto; padding-top: 8px; }
    .bp-price b { display: block; font-size: 16px; font-weight: 800; color: var(--brand-text); }
    .bp-price s { font-size: 12px; color: var(--bp-muted); }

    .bp-empty { padding: 36px 16px; text-align: center; color: var(--bp-muted); font-size: 14px; border: 1px dashed var(--bp-line); border-radius: 16px; }
    .bp-empty a { display: inline-block; margin-top: 8px; color: var(--brand-text); font-weight: 700; }
    .bp-pages { margin-top: 18px; }
    .bp-powered { margin: 8px 0 0; text-align: center; font-size: 12px; }
    .bp-powered a { color: var(--bp-muted); text-decoration: none; }

    @media (min-width: 640px) {
        .bp-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .bp-vouchers { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (min-width: 1024px) {
        .bp-shell {
            display: grid; grid-template-columns: 340px minmax(0, 1fr); gap: 32px; align-items: start;
            padding: 24px 32px 48px;
        }
        .bp-side { position: sticky; top: 84px; margin-top: 0; z-index: 2; }
        .bp-card {
            padding: 18px; background: var(--bp-surface); border: 1px solid var(--bp-line); border-radius: 22px;
            max-height: calc(100vh - 104px); overflow-y: auto; scrollbar-width: thin;
        }
        .bp-avatar { border: 0; width: 58px; height: 58px; }
        .bp-links { margin: 0; padding: 0; overflow: visible; }
        .bp-socials a, .bp-socials button { background: transparent; }
        .bp-main { margin-top: 28px; }
        .bp-chips { margin-left: 0; margin-right: 0; padding: 0; flex-wrap: wrap; overflow: visible; }
        .bp-sort { max-width: none; }
    }

    @media (min-width: 1200px) {
        .bp-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    @media (prefers-reduced-motion: reduce) {
        .bp-link, .bp-product, .bp-thumb img { transition: none; }
    }
</style>
