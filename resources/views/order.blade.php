<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $store ? $store->name : 'Resto Order' }} - Meja {{ $table }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- ── PWA META TAGS ── --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#e31c23">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Resto Order">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">

    <style>
        :root {
            --primary: #e31c23;
            --primary-dark: #b9151b;
            --primary-glow: rgba(227, 28, 35, 0.35);
            --glass-bg: rgba(255, 255, 255, 0.55);
            --glass-bg-strong: rgba(255, 255, 255, 0.88);
            --glass-border: rgba(255, 255, 255, 0.6);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            --blur: blur(20px);
            --text: #1a1a1a;
            --muted: #888;
            --radius: 16px;
            --phone-w: 430px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        /* ─── DESKTOP BACKGROUND ── */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 20%, #ffeaa7 40%, #dfe6e9 60%, #a8edea 80%, #fed6e3 100%);
            background-size: 400% 400%;
            animation: gradientShift 14s ease infinite;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ─── PHONE FRAME / APP SHELL ── */
        .phone-shell {
            width: 100%;
            max-width: var(--phone-w);
            min-height: 100vh;
            background: #f5f5f5;
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 60px rgba(0,0,0,0.22);
            overflow: hidden;
        }

        /* ─── STICKY HEADER ── */
        .top-header {
            background: var(--glass-bg-strong);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            position: sticky;
            top: 0;
            z-index: 200;
            height: 58px;
        }

        .logo-box {
            height: 38px;
            display: flex;
            align-items: center;
        }

        .logo-box img {
            height: 38px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.15));
        }

        .logo-text {
            font-size: 19px;
            font-weight: 900;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            background: var(--primary-glow);
            border: 2px solid var(--primary);
            border-radius: 20px;
            padding: 5px 11px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .cart-badge:active {
            background: var(--primary);
            transform: scale(0.95);
        }

        .cart-badge .icon { font-size: 15px; }

        /* ─── BRANCH BAR ── */
        .branch-bar {
            background: rgba(255,255,255,0.75);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            border-bottom: 3px solid var(--primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 16px;
            position: sticky;
            top: 58px;
            z-index: 190;
        }

        .branch-left {
            display: flex;
            align-items: center;
            gap: 7px;
            font-weight: 700;
            font-size: 13px;
        }

        .branch-icon { font-size: 16px; }
        .chevron { font-size: 10px; color: var(--muted); }
        .search-icon { font-size: 18px; cursor: pointer; opacity: 0.75; }

        /* ─── TABLE INFO PILL ── */
        .table-info {
            background: linear-gradient(135deg, rgba(227,28,35,0.3), rgba(227,28,35,0.15));
            border-bottom: 1px solid rgba(227,28,35,0.35);
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            color: #5a4500;
            text-align: center;
            letter-spacing: 0.2px;
        }

        /* ─── SCROLLABLE CONTENT AREA ── */
        .scroll-area {
            flex: 1;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 140px; /* space for bottom nav + footer cart */
            scroll-behavior: smooth;
        }

        /* ─── CATEGORY TABS (bottom-style, horizontal scroll) ── */
        .cat-tabs {
            display: flex;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 0 4px;
            gap: 0;
            position: sticky;
            top: 102px; /* 58 header + 44 branch */
            z-index: 180;
            scrollbar-width: none;
        }

        .cat-tabs::-webkit-scrollbar { display: none; }

        .cat-tab {
            flex-shrink: 0;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }

        .cat-tab.active {
            color: var(--primary-dark);
            border-bottom-color: var(--primary);
            background: rgba(227,28,35,0.07);
        }

        .cat-tab:active {
            background: rgba(227,28,35,0.15);
        }

        /* ─── SECTION HEADER ── */
        .section-header {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 16px 14px 10px;
        }

        .section-badge {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #1a1a1a;
            font-weight: 800;
            font-size: 9px;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 20px;
            white-space: nowrap;
            box-shadow: 0 2px 8px var(--primary-glow);
            letter-spacing: 0.6px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--text);
        }

        /* ─── CATEGORY SECTION (show/hide) ── */
        .category-section { display: none; }
        .category-section.active { display: block; }

        /* ─── MENU LIST ── */
        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0 12px 12px;
        }

        /* ─── MENU ROW (card) ── */
        .menu-row {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: var(--radius);
            padding: 12px 12px;
            gap: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            transition: all 0.18s ease;
            -webkit-tap-highlight-color: transparent;
            cursor: pointer;
        }

        .menu-row:active {
            transform: scale(0.98);
            box-shadow: 0 1px 6px rgba(0,0,0,0.08);
        }

        .menu-thumb {
            width: 74px;
            height: 74px;
            border-radius: 12px;
            object-fit: cover;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
        }

        .menu-thumb-placeholder {
            width: 74px;
            height: 74px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(227,28,35,0.18), rgba(227,28,35,0.06));
            border: 1px solid rgba(227,28,35,0.2);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .menu-info {
            flex: 1;
            min-width: 0;
        }

        .menu-info .name {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 5px;
            color: var(--text);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-info .price {
            font-size: 14px;
            color: #b9151b;
            font-weight: 800;
        }

        /* ─── ADD / QTY BUTTON ── */
        .qty-ctrl {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .add-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid rgba(200,200,200,0.5);
            background: #f7f7f7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            color: #555;
            transition: all 0.18s ease;
            font-weight: 300;
            -webkit-tap-highlight-color: transparent;
            line-height: 1;
            user-select: none;
        }

        .add-circle:active {
            background: var(--primary);
            border-color: var(--primary-dark);
            transform: scale(0.88);
        }

        .add-circle.in-cart {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary-dark);
            color: #1a1a1a;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 3px 10px var(--primary-glow);
        }

        /* ─── PAKET SECTION ── */
        .paket-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 0 12px 12px;
        }

        .paket-card {
            display: flex;
            background: #fff;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: all 0.18s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .paket-card:active { transform: scale(0.98); }

        .paket-img {
            width: 95px;
            min-height: 95px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .paket-img-placeholder {
            width: 95px;
            min-height: 95px;
            flex-shrink: 0;
            background: linear-gradient(135deg, rgba(227,28,35,0.18), rgba(227,28,35,0.07));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .paket-body {
            flex: 1;
            padding: 11px 12px;
            min-width: 0;
        }

        .paket-nama {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 2px;
            color: var(--text);
        }

        .paket-porsi {
            font-size: 10px;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .paket-harga {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }

        .paket-harga .promo {
            font-size: 14px;
            font-weight: 800;
            color: #b9151b;
        }

        .paket-harga .normal {
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: line-through;
        }

        .paket-isi {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .paket-isi li {
            font-size: 10px;
            color: #666;
            font-weight: 500;
            padding-left: 10px;
            position: relative;
        }

        .paket-isi li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--primary-dark);
            font-weight: 900;
        }

        .paket-add-wrap {
            display: flex;
            align-items: center;
            padding: 0 12px 0 0;
            flex-shrink: 0;
        }

        .paket-add-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid rgba(200,200,200,0.5);
            background: #f7f7f7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            color: #555;
            transition: all 0.18s ease;
            font-weight: 300;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }

        .paket-add-btn:active { transform: scale(0.88); background: var(--primary); border-color: var(--primary-dark); }

        .paket-add-btn.in-cart {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary-dark);
            color: #1a1a1a;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 3px 10px var(--primary-glow);
        }

        /* ─── FOOTER CART ── */
        .footer-cart {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: var(--phone-w);
            background: #1a1a1a;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            z-index: 300;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { transform: translateX(-50%) translateY(100%); opacity: 0; }
            to   { transform: translateX(-50%) translateY(0);    opacity: 1; }
        }

        .footer-cart .cart-summary {
            flex: 1;
        }

        .footer-cart .cart-summary .count {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
        }

        .footer-cart .cart-summary .total {
            font-size: 17px;
            font-weight: 800;
            color: #fff;
        }

        .order-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #1a1a1a;
            border: none;
            padding: 13px 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 0 4px 16px var(--primary-glow);
            transition: all 0.2s ease;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }

        .order-btn:active {
            transform: scale(0.96);
            box-shadow: 0 2px 8px var(--primary-glow);
        }

        .footer-cart.hidden { display: none; }

        /* ─── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--muted);
        }

        .empty-state .emoji { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 13px; font-weight: 600; }

        /* ─── DESKTOP: decorative side hints ── */
        @media (min-width: 500px) {
            body::before, body::after {
                display: none;
            }
        }

        /* ─── SCROLLBAR HIDE ── */
        .scroll-area::-webkit-scrollbar { display: none; }
        .scroll-area { scrollbar-width: none; }

        /* ─── DETAIL PESANAN OVERLAY ── */
        .detail-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(4px);
            z-index: 500;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .detail-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .detail-panel {
            width: 100%;
            max-width: var(--phone-w);
            background: #fff;
            border-radius: 24px 24px 0 0;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            transform: translateY(100%);
            transition: transform 0.38s cubic-bezier(0.32, 0.72, 0, 1);
            box-shadow: 0 -8px 40px rgba(0,0,0,0.18);
        }

        .detail-overlay.open .detail-panel {
            transform: translateY(0);
        }

        .detail-handle {
            width: 40px;
            height: 4px;
            background: #ddd;
            border-radius: 2px;
            margin: 12px auto 0;
            flex-shrink: 0;
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px 12px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .detail-header h2 {
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .detail-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f0f0f0;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            color: #555;
            transition: all 0.18s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .detail-close:active {
            background: #e0e0e0;
            transform: scale(0.9);
        }

        .detail-list {
            flex: 1;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            scrollbar-width: none;
        }

        .detail-list::-webkit-scrollbar { display: none; }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fafafa;
            border-radius: 14px;
            padding: 12px 14px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.18s ease;
        }

        .detail-item-emoji {
            font-size: 26px;
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, rgba(227,28,35,0.15), rgba(227,28,35,0.05));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .detail-item-info {
            flex: 1;
            min-width: 0;
        }

        .detail-item-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .detail-item-meta {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
        }

        .detail-item-price {
            font-size: 13px;
            font-weight: 800;
            color: #b9151b;
            white-space: nowrap;
        }

        .detail-item-qty-ctrl {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .detail-qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1.5px solid rgba(200,200,200,0.7);
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            color: #555;
            font-weight: 700;
            transition: all 0.18s ease;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
            line-height: 1;
        }

        .detail-qty-btn.minus:active {
            background: #ffdddd;
            border-color: #f88;
        }

        .detail-qty-btn.plus:active {
            background: var(--primary);
            border-color: var(--primary-dark);
        }

        .detail-qty-num {
            font-size: 14px;
            font-weight: 800;
            min-width: 18px;
            text-align: center;
            color: var(--text);
        }

        .detail-empty {
            text-align: center;
            padding: 40px 24px;
            color: var(--muted);
        }

        .detail-empty .emoji { font-size: 44px; margin-bottom: 10px; }
        .detail-empty p { font-size: 13px; font-weight: 600; }

        .detail-footer {
            padding: 14px 18px;
            border-top: 1px solid rgba(0,0,0,0.06);
            flex-shrink: 0;
            background: #fff;
        }

        .detail-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .detail-total-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
        }

        .detail-total-amount {
            font-size: 20px;
            font-weight: 900;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .detail-confirm-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #1a1a1a;
            border: none;
            padding: 15px 20px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 4px 16px var(--primary-glow);
            transition: all 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .detail-confirm-btn:active {
            transform: scale(0.97);
            box-shadow: 0 2px 8px var(--primary-glow);
        }

        /* ─── SAJIAN OVERLAY ── */
        .sajian-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(4px);
            z-index: 600;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.28s ease;
        }

        .sajian-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .sajian-panel {
            width: 100%;
            max-width: var(--phone-w);
            background: #fff;
            border-radius: 24px 24px 0 0;
            display: flex;
            flex-direction: column;
            transform: translateY(100%);
            transition: transform 0.35s cubic-bezier(0.32, 0.72, 0, 1);
            box-shadow: 0 -8px 40px rgba(0,0,0,0.2);
            max-height: 85vh;
            overflow: hidden;
        }

        .sajian-overlay.open .sajian-panel {
            transform: translateY(0);
        }

        .sajian-handle {
            width: 40px;
            height: 4px;
            background: #ddd;
            border-radius: 2px;
            margin: 12px auto 0;
            flex-shrink: 0;
        }

        .sajian-header {
            padding: 14px 18px 10px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .sajian-menu-name {
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 2px;
        }

        .sajian-menu-price {
            font-size: 13px;
            font-weight: 700;
            color: #b9151b;
        }

        .sajian-question {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .sajian-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px 16px 4px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            scrollbar-width: none;
        }

        .sajian-list::-webkit-scrollbar { display: none; }

        .sajian-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            border-radius: 14px;
            border: 2px solid rgba(0,0,0,0.08);
            cursor: pointer;
            transition: all 0.18s ease;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }

        .sajian-option:active {
            background: rgba(227,28,35,0.1);
        }

        .sajian-option.selected {
            border-color: var(--primary);
            background: rgba(227,28,35,0.1);
        }

        .sajian-radio {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #ccc;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.18s ease;
        }

        .sajian-option.selected .sajian-radio {
            border-color: var(--primary-dark);
            background: var(--primary);
        }

        .sajian-radio::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #1a1a1a;
            display: none;
        }

        .sajian-option.selected .sajian-radio::after {
            display: block;
        }

        .sajian-option-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        /* ── MINUMAN TYPE (Ice / Hot) ── */
        .minuman-type-option {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: 1.5px solid #e0e0e0;
            border-radius: 14px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.18s ease;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .minuman-type-option.selected {
            border-color: var(--primary);
            background: rgba(227,28,35,0.06);
        }
        .minuman-type-radio {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #ccc;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.18s;
        }
        .minuman-type-option.selected .minuman-type-radio {
            border-color: var(--primary);
            background: var(--primary);
        }
        .minuman-type-radio::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #fff;
            display: none;
        }
        .minuman-type-option.selected .minuman-type-radio::after {
            display: block;
        }
        .minuman-type-emoji {
            font-size: 22px;
            line-height: 1;
        }
        .minuman-type-text {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        /* ── ONS CHECKBOX + RANGE DROPDOWN ── */
        .ons-item-wrap {
            border: 1.5px solid #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 8px;
            transition: border-color 0.18s, background 0.18s;
        }
        .ons-item-wrap.checked {
            border-color: var(--primary);
            background: rgba(227,28,35,0.04);
        }
        .ons-cb-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .ons-cb-box {
            width: 20px;
            height: 20px;
            border-radius: 5px;
            border: 2px solid #ccc;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.18s ease;
            background: #fff;
            position: relative;
        }
        .ons-item-wrap.checked .ons-cb-box {
            border-color: var(--primary);
            background: var(--primary);
        }
        .ons-cb-box::after {
            content: '';
            width: 5px;
            height: 9px;
            border: 2px solid #fff;
            border-top: none;
            border-left: none;
            transform: rotate(45deg) translateY(-1px);
            opacity: 0;
            transition: opacity 0.15s;
        }
        .ons-item-wrap.checked .ons-cb-box::after {
            opacity: 1;
        }
        .ons-cb-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            flex: 1;
        }
        .ons-range-wrap {
            display: none;
            padding: 0 14px 12px 46px;
        }
        .ons-item-wrap.checked .ons-range-wrap {
            display: block;
        }
        .ons-select-wrap {
            position: relative;
            width: 100%;
        }
        .ons-select {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            padding: 9px 36px 9px 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
            font-family: inherit;
        }
        .ons-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(227,28,35,0.12);
        }
        .ons-select-arrow {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #999;
            pointer-events: none;
            line-height: 1;
        }

        .sajian-footer {
            padding: 12px 16px 16px;
            border-top: 1px solid rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .sajian-add-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #1a1a1a;
            border: none;
            padding: 14px 20px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 16px var(--primary-glow);
            transition: all 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .sajian-add-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            box-shadow: none;
        }

        .sajian-add-btn:not(:disabled):active {
            transform: scale(0.97);
        }

        /* ─── PAYMENT OVERLAY ── */
        .payment-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(4px);
            z-index: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 20px;
        }

        .payment-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .payment-panel {
            width: 100%;
            max-width: 380px;
            background: #fdfaf5;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.95);
            transition: transform 0.3s cubic-bezier(0.32, 0.72, 0, 1);
        }

        .payment-overlay.open .payment-panel {
            transform: scale(1);
        }

        .payment-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            background: #fff;
        }

        .payment-header h2 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text);
        }

        .payment-close {
            background: none;
            border: none;
            font-size: 20px;
            color: var(--muted);
            cursor: pointer;
        }

        .payment-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
            max-height: 70vh;
        }

        .payment-total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 14px 16px;
            background: #f3f0e9;
        }

        .payment-total-box span {
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .payment-total-box strong {
            font-size: 18px;
            font-weight: 800;
            color: #b9151b;
        }

        .payment-methods {
            display: flex;
            gap: 10px;
        }

        .payment-method-btn {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #f9f9f9;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 12px;
            padding: 14px 0;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .payment-method-btn.active {
            background: rgba(227,28,35,0.15);
            border: 1px solid var(--primary-dark);
            box-shadow: 0 4px 12px rgba(227,28,35,0.2);
        }

        .payment-method-icon {
            font-size: 20px;
        }

        .promo-box {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .promo-box label {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
        }

        .promo-input-group {
            display: flex;
            gap: 8px;
        }

        .promo-input-group input {
            flex: 1;
            padding: 12px 14px;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            font-size: 13px;
            background: #fdfdfd;
            outline: none;
        }

        .promo-input-group button {
            padding: 0 16px;
            border: 1px solid rgba(227,28,35,0.4);
            background: rgba(227,28,35,0.15);
            color: #b9151b;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
        }

        .payment-details-box {
            background: #f9f9f9;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            display: none;
        }

        .payment-details-box.active {
            display: block;
        }

        .payment-details-box p {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .payment-details-box h3 {
            font-size: 18px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        .payment-details-box img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-top: 8px;
        }

        .payment-warning {
            font-size: 11px;
            text-align: center;
            color: var(--muted);
            margin-top: 4px;
        }

        .payment-footer {
            display: flex;
            gap: 12px;
            padding: 16px 20px;
            background: #fff;
            border-top: 1px solid rgba(0,0,0,0.06);
        }

        .btn-cancel {
            flex: 1;
            padding: 14px;
            background: #f0f0f0;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            cursor: pointer;
        }

        .btn-confirm {
            flex: 2;
            padding: 14px;
            background: var(--primary-dark);
            border: none;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(212, 169, 0, 0.4);
        }

        /* ─── PROOF UPLOAD BOX ── */
        .proof-upload-box {
            display: none;
            flex-direction: column;
            gap: 10px;
            background: #f9f9f9;
            border: 1.5px dashed rgba(227,28,35,0.6);
            border-radius: 12px;
            padding: 16px;
        }

        .proof-upload-box.active { display: flex; }

        .proof-upload-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .proof-upload-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 14px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.18s;
        }

        .proof-upload-area:active { background: rgba(227,28,35,0.08); }
        .proof-upload-icon { font-size: 28px; }
        .proof-upload-text { font-size: 12px; font-weight: 600; color: var(--muted); }

        .proof-preview {
            width: 100%;
            border-radius: 10px;
            max-height: 160px;
            object-fit: contain;
            display: none;
        }

        .proof-status {
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            padding: 8px 12px;
            border-radius: 8px;
            display: none;
        }

        .proof-status.success { background: #e6faf0; color: #1a7a45; display: block; }
        .proof-status.warning { background: #fff8e1; color: #896a00; display: block; }

        /* ─── SUCCESS / RECEIPT OVERLAY ── */
        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.65);
            backdrop-filter: blur(5px);
            z-index: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 20px;
        }

        .success-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .receipt-container {
            width: 100%;
            max-width: 400px;
            transform: translateY(20px) scale(0.95);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 90vh;
        }

        .success-overlay.open .receipt-container {
            transform: translateY(0) scale(1);
        }

        .receipt-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-print {
            background: #b9151b;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(212, 169, 0, 0.3);
        }

        .btn-tutup {
            background: #e0e0e0;
            color: #333;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }

        .receipt-panel {
            background: #fff;
            border-radius: 4px;
            padding: 24px 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
            overflow-y: auto;
            position: relative;
            font-family: 'Courier New', Courier, monospace;
            color: #1a1a1a;
        }

        /* Zigzag border effect at bottom */
        .receipt-panel::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 100%;
            height: 16px;
            background: radial-gradient(circle, transparent, transparent 50%, #fff 50%, #fff 100%) -8px -8px / 16px 16px repeat-x;
        }

        .rcpt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .rcpt-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 10px;
            display: block;
        }

        .rcpt-store-name {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 6px;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif; /* Keep store name sans-serif */
        }

        .rcpt-store-address {
            font-size: 12px;
            color: #555;
            line-height: 1.4;
        }

        .rcpt-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 15px;
            color: #333;
        }

        .rcpt-meta div {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .rcpt-meta .right {
            text-align: right;
        }

        .rcpt-divider {
            border-top: 2px dashed #bbb;
            margin: 12px 0;
        }

        .rcpt-item {
            font-size: 12px;
            margin-bottom: 10px;
        }

        .rcpt-item-name {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .rcpt-item-calc {
            display: flex;
            justify-content: space-between;
            color: #444;
        }

        .rcpt-total-row {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 900;
            margin: 15px 0;
        }

        .rcpt-footer {
            text-align: center;
            font-size: 12px;
            color: #555;
            margin-top: 20px;
            line-height: 1.6;
        }

        /* ── WAITING OVERLAY ── */
        .waiting-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .waiting-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .waiting-text {
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            padding: 0 20px;
        }

        /* ── PRINT MEDIA QUERY ── */
        @media print {
            body * {
                visibility: hidden;
            }
            .success-overlay {
                position: absolute;
                left: 0;
                top: 0;
                padding: 0;
                background: none;
                backdrop-filter: none;
            }
            .receipt-panel, .receipt-panel * {
                visibility: visible;
            }
            .receipt-panel {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                border-radius: 0;
                padding: 10px;
            }
            .receipt-actions {
                display: none !important;
            }
            .receipt-panel::after {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="phone-shell">

        {{-- ── TOP HEADER ── --}}
        <div class="top-header">
            <div class="logo-box">
                @if($store && $store->logo)
                    <img src="{{ asset('storage/' . $store->logo) }}" alt="Logo">
                @else
                    <span class="logo-text">{{ $store ? $store->name : 'RESTO' }}</span>
                @endif
            </div>
            <div class="header-right">
                <div class="cart-badge" id="cart-badge-top">
                    <span class="icon">🛒</span>
                    <span id="cart-count-top">0</span>
                </div>
            </div>
        </div>

        {{-- ── BRANCH BAR ── --}}
        <div class="branch-bar">
            <div class="branch-left">
                <span class="branch-icon">🏪</span>
                <span>{{ $store ? $store->name : 'Nama Toko' }}</span>
                <span class="chevron">▾</span>
            </div>
            <span class="search-icon">🔍</span>
        </div>

        {{-- ── TABLE INFO ── --}}
        <div class="table-info">🍽 Meja Nomor: <strong>{{ $table }}</strong> &nbsp;|&nbsp; {{ $store ? $store->hours : '10:00 - 23:00' }}</div>

        <div class="cat-tabs" id="cat-tabs">
            @foreach($categories as $category)
                <div class="cat-tab {{ $loop->first ? 'active' : '' }}"
                     id="tab-{{ $category->id }}"
                     onclick="selectTab({{ $category->id }}, this)">
                    {{ $category->name }}
                </div>
            @endforeach
            @if($paketMenus->isNotEmpty())
                <div class="cat-tab"
                     id="tab-paket"
                     onclick="selectTab('paket', this)">
                    🍱 Paket
                </div>
            @endif
        </div>

        {{-- ── SCROLLABLE CONTENT ── --}}
        <div class="scroll-area" id="scroll-area">

            @foreach($categories as $category)
                <div class="category-section {{ $loop->first ? 'active' : '' }}" id="cat-{{ $category->id }}">
                    <div class="section-header">
                        <span class="section-badge">Menu</span>
                        <span class="section-title">{{ $category->name }}</span>
                    </div>
                    <div class="menu-list">
                        @forelse($category->menus as $menu)
                            <div class="menu-row">
                                @if($menu->image)
                                    <img src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}"
                                         alt="{{ $menu->name }}"
                                         class="menu-thumb"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="menu-thumb-placeholder" style="display:none;">🍽</div>
                                @else
                                    <div class="menu-thumb-placeholder">🍽</div>
                                @endif
                                <div class="menu-info">
                                    <div class="name">{{ $menu->name }}</div>
                                    <div class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                                </div>
                                <div class="qty-ctrl">
                                    <button class="add-circle"
                                            id="btn-{{ $menu->id }}"
                                            data-sajian="{{ json_encode($menu->sajian ?? []) }}"
                                            data-tambah-ons="{{ $menu->tambah_ons }}"
                                            data-ons-ukuran="{{ json_encode($menu->ons_ukuran ?? []) }}"
                                            data-minuman-type="{{ json_encode($menu->minuman_type ?? []) }}"
                                            onclick="pilihSajian({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, this)">
                                        +
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="emoji">🍽</div>
                                <p>Belum ada menu tersedia</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach

            {{-- ── PAKET MENU SECTION ── --}}
            @if($paketMenus->isNotEmpty())
                <div class="category-section" id="cat-paket">
                    <div class="section-header">
                        <span class="section-badge">Spesial</span>
                        <span class="section-title">Paket Menu</span>
                    </div>
                    <div class="paket-grid">
                        @foreach($paketMenus as $paket)
                            <div class="paket-card">
                                @if($paket->gambar)
                                    <img src="{{ asset('storage/' . $paket->gambar) }}"
                                         alt="{{ $paket->nama_paket }}"
                                         class="paket-img"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="paket-img-placeholder" style="display:none;">🍱</div>
                                @else
                                    <div class="paket-img-placeholder">🍱</div>
                                @endif
                                <div class="paket-body">
                                    <div class="paket-nama">{{ $paket->nama_paket }}</div>
                                    <div class="paket-porsi">{{ $paket->porsi }}</div>
                                    <div class="paket-harga">
                                        <span class="promo">Rp {{ number_format($paket->harga_promo, 0, ',', '.') }}</span>
                                        @if($paket->harga_normal)
                                            <span class="normal">Rp {{ number_format($paket->harga_normal, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    @if($paket->isi_paket && count($paket->isi_paket) > 0)
                                        <ul class="paket-isi">
                                            @foreach($paket->isi_paket as $item)
                                                <li>{{ $item['item'] ?? $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div class="paket-add-wrap">
                                    <button class="paket-add-btn"
                                            id="pbtn-{{ $paket->id }}"
                                            onclick="addToCart('p{{ $paket->id }}', '{{ addslashes($paket->nama_paket) }}', {{ $paket->harga_promo }}, this)">
                                        +
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>{{-- end scroll-area --}}

        {{-- ── FOOTER CART ── --}}
        <div class="footer-cart hidden" id="footer-cart">
            <div class="cart-summary">
                <div class="count"><span id="cart-count">0</span> item dipilih</div>
                <div class="total">Rp <span id="cart-total">0</span></div>
            </div>
            <button class="order-btn" onclick="bukaDetail()">Pesan Sekarang →</button>
        </div>

    </div>{{-- end phone-shell --}}

    {{-- ── PILIH SAJIAN OVERLAY ── --}}
    <div class="sajian-overlay" id="sajian-overlay" onclick="tutupSajianLuar(event)">
        <div class="sajian-panel" id="sajian-panel">
            <div class="sajian-handle"></div>
            <div class="sajian-header">
                <div class="sajian-menu-name" id="sajian-menu-name">Nama Menu</div>
                <div class="sajian-menu-price" id="sajian-menu-price">Rp 0</div>
                <div class="sajian-question">Pilih Pilihan Sajian</div>
            </div>
            <div class="sajian-list" id="sajian-list"></div>
            <div class="sajian-footer">
                <button class="sajian-add-btn" id="sajian-add-btn" onclick="konfirmasiSajian()" disabled>
                    Tambahkan ke Pesanan
                </button>
            </div>
        </div>
    </div>

    {{-- ── DETAIL PESANAN OVERLAY ── --}}
    <div class="detail-overlay" id="detail-overlay" onclick="tutupDetailLuar(event)">
        <div class="detail-panel" id="detail-panel">
            <div class="detail-handle"></div>

            <div class="detail-header">
                <h2>🧾 Detail Pesanan</h2>
                <button class="detail-close" onclick="tutupDetail()">✕</button>
            </div>

            <div class="detail-list" id="detail-list">
                {{-- item diisi oleh JavaScript --}}
            </div>

            <div class="detail-footer">
                <div class="detail-total-row">
                    <span class="detail-total-label">Total Pembayaran</span>
                    <span class="detail-total-amount" id="detail-total-amount">Rp 0</span>
                </div>
                <button class="detail-confirm-btn" onclick="tutupDetail(); bukaPayment();">✅ Konfirmasi Pesanan</button>
            </div>
        </div>
    </div>

    {{-- ── PAYMENT OVERLAY ── --}}
    <div class="payment-overlay" id="payment-overlay">
        <div class="payment-panel">
            <div class="payment-header">
                <h2>Pilih Pembayaran</h2>
                <button class="payment-close" onclick="tutupPayment()">✕</button>
            </div>
            <div class="payment-body">
                <div class="payment-total-box">
                    <span>Total Tagihan</span>
                    <strong id="payment-total-amount">Rp 0</strong>
                </div>

                <div class="payment-methods">
                    <div class="payment-method-btn" id="method-tunai" onclick="pilihMetode('tunai')">
                        <span class="payment-method-icon">💵</span>
                        <span>Tunai</span>
                    </div>
                    <div class="payment-method-btn" id="method-qris" onclick="pilihMetode('qris')">
                        <span class="payment-method-icon">📱</span>
                        <span>QRIS</span>
                    </div>
                    <div class="payment-method-btn" id="method-transfer" onclick="pilihMetode('transfer')">
                        <span class="payment-method-icon">💳</span>
                        <span>Transfer</span>
                    </div>
                </div>

                <div class="payment-details-box" id="details-transfer">
                    <p>Transfer ke Rekening {{ $paymentSetting->transfer_bank_name ?? 'Bank' }}</p>
                    <h3>{{ $paymentSetting->transfer_account_number ?? '-' }}</h3>
                    <p>a.n {{ $paymentSetting->transfer_account_name ?? '-' }}</p>
                </div>

                <div class="payment-details-box" id="details-qris">
                    <p>Scan kode QRIS ini dengan aplikasi E-Wallet atau M-Banking Anda.</p>
                    @if(isset($paymentSetting) && $paymentSetting->qris_image)
                        <img src="{{ str_starts_with($paymentSetting->qris_image, 'http') ? $paymentSetting->qris_image : asset('storage/' . $paymentSetting->qris_image) }}" alt="QRIS Code">
                    @else
                        <h3>QRIS Belum Diatur</h3>
                    @endif
                </div>
                
                <div class="payment-details-box" id="details-tunai">
                    <p>Silakan menuju kasir untuk melakukan pembayaran secara langsung.</p>
                </div>

                <p class="payment-warning" id="payment-warning" style="display:none;">
                    Pastikan uang sudah masuk ke rekening sebelum klik Konfirmasi Bayar.
                </p>
            </div>
            <div class="payment-footer">
                <button class="btn-cancel" onclick="tutupPayment()">Batal</button>
                <button class="btn-confirm" id="btn-submit-order" onclick="submitOrder()">✓ Konfirmasi Bayar</button>
            </div>
        </div>
    </div>

    {{-- ── WAITING OVERLAY (MENUNGGU KONFIRMASI) ── --}}
    <div class="waiting-overlay" id="waiting-overlay">
        <div class="spinner"></div>
        <div class="waiting-text" id="waiting-text">Pesanan Diterima.<br>Menunggu Kasir Memverifikasi Pembayaran Anda...</div>
    </div>

    {{-- ── RECEIPT OVERLAY (SUCCESS) ── --}}
    <div class="success-overlay" id="success-overlay">
        <div class="receipt-container">
            <div class="receipt-actions no-print">
                <button class="btn-print" onclick="window.print()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Print
                </button>
                <button class="btn-tutup" onclick="tutupSuccess()">Tutup</button>
            </div>
            
            <div class="receipt-panel" id="receipt-panel">
                {{-- Diisi oleh JS --}}
            </div>
        </div>
    </div>

    <script>
        let cart = {};
        // State sementara untuk popup sajian
        let _sajianCtx = { id: null, name: '', price: 0, btn: null, pilihanIdx: null, hasOns: false, selectedOns: null, computedPrice: null, hargaPerOns: 0 };

        /* ── PILIH SAJIAN ── */
        function pilihSajian(id, name, price, btn) {
            let rawSajian = btn.getAttribute('data-sajian');

            // ── Cek apakah ini menu minuman ──
            let rawMinumanType = btn.getAttribute('data-minuman-type');
            let minumanTypesArr = [];
            if (rawMinumanType) {
                try {
                    const parsed = JSON.parse(rawMinumanType);
                    if (Array.isArray(parsed)) {
                        minumanTypesArr = parsed;
                    } else if (typeof parsed === 'string') {
                        minumanTypesArr = [parsed];
                    }
                } catch(e) {
                    minumanTypesArr = [rawMinumanType];
                }
            }

            if (minumanTypesArr.length > 0) {
                // Minuman: tampilkan pilihan Ice / Hot
                _sajianCtx = { id, name, price, btn, pilihanIdx: null, hasOns: false, selectedOns: null, computedPrice: null, hargaPerOns: price };
                document.getElementById('sajian-menu-name').innerText = name;
                document.getElementById('sajian-menu-price').innerText = 'Rp ' + price.toLocaleString('id-ID');

                const list = document.getElementById('sajian-list');
                let html = `<div style="font-weight:600;margin-bottom:12px;font-size:14px;color:#666;">Pilih Type:</div>`;

                const types = [];
                if (minumanTypesArr.includes('ice') || minumanTypesArr.includes('both')) {
                    types.push({ key: 'Ice (Es)', emoji: '🧊', label: 'Ice (Es)' });
                }
                if (minumanTypesArr.includes('hot') || minumanTypesArr.includes('both')) {
                    types.push({ key: 'Hot (Panas)', emoji: '☕', label: 'Hot (Panas)' });
                }

                types.forEach(t => {
                    html += `<div class="minuman-type-option" id="mtype-${t.key.replace(/\s/g,'_')}" onclick="pilihOpsiMinuman('${t.key}')">
                        <div class="minuman-type-radio"></div>
                        <span class="minuman-type-emoji">${t.emoji}</span>
                        <span class="minuman-type-text">${t.label}</span>
                    </div>`;
                });

                list.innerHTML = html;
                document.getElementById('sajian-add-btn').disabled = true;
                document.getElementById('sajian-overlay').classList.add('open');
                document.body.style.overflow = 'hidden';
                return;
            }

            // ── Baca data ons_ukuran (JSON terstruktur dari admin) ──
            let rawOnsUkuran = btn.getAttribute('data-ons-ukuran') || '{}';
            let onsUkuran = {};
            try { onsUkuran = JSON.parse(rawOnsUkuran) || {}; } catch(e) { onsUkuran = {}; }

            // ── Fallback ke data lama (tambah_ons string) jika ons_ukuran kosong ──
            let rawOns = btn.getAttribute('data-tambah-ons') || '';
            let rawOnsLower = rawOns.toLowerCase();

            // Bangun daftar opsi ons dari data terstruktur
            const onsOptions = [];
            const ukuranOrder = ['kecil', 'sedang', 'besar'];
            const ukuranLabel = { kecil: 'Kecil', sedang: 'Sedang', besar: 'Besar' };

            let hasStructuredOns = false;
            ukuranOrder.forEach(uk => {
                const data = onsUkuran[uk];
                if (data && data.enabled) {
                    hasStructuredOns = true;
                    const dari = data.dari !== null && data.dari !== undefined && data.dari !== '' ? data.dari : null;
                    const ke   = data.ke   !== null && data.ke   !== undefined && data.ke   !== '' ? data.ke   : null;
                    const dariLabel = dari !== null ? dari : '?';
                    const keLabel   = ke   !== null ? ke   : '?';
                    const label = `${ukuranLabel[uk]} (${dariLabel} - ${keLabel} ons)`;
                    onsOptions.push({ key: label, label: label, idKey: ukuranLabel[uk], dari: dari, ke: ke });
                }
            });

            // Jika tidak ada data terstruktur, fallback ke string lama
            if (!hasStructuredOns) {
                if (rawOnsLower.includes('kecil'))  onsOptions.push({ key: 'Kecil (5 - 7 ons)',   label: 'Kecil (5 - 7 ons)',   idKey: 'Kecil',  dari: 5, ke: 7  });
                if (rawOnsLower.includes('sedang')) onsOptions.push({ key: 'Sedang (8 - 10 ons)', label: 'Sedang (8 - 10 ons)', idKey: 'Sedang', dari: 8, ke: 10 });
                if (rawOnsLower.includes('besar'))  onsOptions.push({ key: 'Besar (10 - 12 ons)', label: 'Besar (10 - 12 ons)', idKey: 'Besar',  dari: 10, ke: 12 });
            }

            let hasOns = onsOptions.length > 0;

            let sajianList = [];
            if (rawSajian) {
                try {
                    sajianList = JSON.parse(rawSajian) || [];
                } catch(e) { console.error('Error parse sajian:', e); }
            }

            // Jika tidak ada pilihan sajian dan tidak ada tambah ons, langsung tambah ke cart
            if ((!sajianList || sajianList.length === 0) && !hasOns) {
                addToCart(id, name, price, null, null, btn);
                return;
            }
            // Simpan konteks (termasuk harga_per_ons dari ons_ukuran)
            const hargaPerOns = onsUkuran.harga_per_ons ? parseInt(onsUkuran.harga_per_ons) : price;
            _sajianCtx = { id, name, price, btn, pilihanIdx: null, hasOns: hasOns, selectedOns: null, computedPrice: null, hargaPerOns: hargaPerOns };

            // Isi header
            document.getElementById('sajian-menu-name').innerText = name;
            document.getElementById('sajian-menu-price').innerText = 'Rp ' + price.toLocaleString('id-ID');

            // Isi opsi
            const list = document.getElementById('sajian-list');
            let html = '';
            if (sajianList && sajianList.length > 0) {
                html += `<div style="font-weight:600;margin-bottom:8px;font-size:14px;color:#666;">Pilihan Sajian:</div>`;
                sajianList.forEach((s, idx) => {
                    const label = s.nama || s;
                    html += `<div class="sajian-option sajian-item" id="sopt-${idx}" onclick="pilihOpsiSajian(${idx})">
                        <div class="sajian-radio"></div>
                        <span class="sajian-option-name">${label}</span>
                    </div>`;
                });
            }
            if (hasOns) {
                html += `<div style="margin-top:16px;"><div style="font-weight:600;margin-bottom:8px;font-size:14px;color:#666;">Tambah Ons (Opsional):</div>`;
                onsOptions.forEach((o) => {
                    // Generate opsi angka dari range (dari..ke)
                    let rangeOptions = '<option value="">-- Pilih --</option>';
                    const dari = parseInt(o.dari);
                    const ke   = parseInt(o.ke);
                    if (!isNaN(dari) && !isNaN(ke) && dari <= ke) {
                        for (let i = dari; i <= ke; i++) {
                            rangeOptions += `<option value="${o.idKey} - ${i} ons">${i} ons</option>`;
                        }
                    } else {
                        // fallback jika range tidak tersedia
                        rangeOptions += `<option value="${o.key}">${o.label}</option>`;
                    }
                    html += `
                    <div class="ons-item-wrap" id="ons-wrap-${o.idKey}">
                        <div class="ons-cb-row" onclick="toggleOnsCheckbox('${o.idKey}', '${o.key}')">
                            <div class="ons-cb-box"></div>
                            <span class="ons-cb-label">${o.label}</span>
                        </div>
                        <div class="ons-range-wrap">
                            <div class="ons-select-wrap">
                                <select class="ons-select" id="ons-sel-${o.idKey}" onchange="selectOnsValue('${o.idKey}', this.value)">
                                    ${rangeOptions}
                                </select>
                                <div class="ons-select-arrow">&#8964;</div>
                            </div>
                        </div>
                    </div>`;
                });
                html += `</div>`;
            }
            list.innerHTML = html;

            // Reset tombol
            document.getElementById('sajian-add-btn').disabled = (sajianList && sajianList.length > 0);

            // Buka overlay
            document.getElementById('sajian-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function pilihOpsiMinuman(key) {
            // Simpan pilihan type (Ice / Hot) ke selectedOns field
            _sajianCtx.selectedOns = key;
            // Update tampilan radio
            document.querySelectorAll('.minuman-type-option').forEach(el => el.classList.remove('selected'));
            const id = 'mtype-' + key.replace(/\s/g, '_');
            const el = document.getElementById(id);
            if (el) el.classList.add('selected');
            // Enable tombol tambah
            document.getElementById('sajian-add-btn').disabled = false;
        }

        function pilihOpsiSajian(idx) {
            _sajianCtx.pilihanIdx = idx;
            document.querySelectorAll('.sajian-item').forEach(el => el.classList.remove('selected'));
            document.getElementById('sopt-' + idx).classList.add('selected');
            document.getElementById('sajian-add-btn').disabled = false;
        }

        function toggleOnsCheckbox(idKey, baseKey) {
            const wrap = document.getElementById('ons-wrap-' + idKey);
            const isChecked = wrap.classList.contains('checked');
            // Uncheck semua dulu
            document.querySelectorAll('.ons-item-wrap').forEach(el => el.classList.remove('checked'));
            document.querySelectorAll('.ons-select').forEach(sel => sel.value = '');
            _sajianCtx.selectedOns = null;
            _sajianCtx.computedPrice = null;
            // Reset harga ke harga dasar
            document.getElementById('sajian-menu-price').innerText = 'Rp ' + _sajianCtx.price.toLocaleString('id-ID');
            if (!isChecked) {
                wrap.classList.add('checked');
                // Jika hanya ada satu opsi angka (fallback), langsung set
                const sel = document.getElementById('ons-sel-' + idKey);
                if (sel && sel.options.length === 2) {
                    sel.value = sel.options[1].value;
                    _sajianCtx.selectedOns = sel.options[1].value;
                    // Hitung harga otomatis
                    const onsCount = 1; // hanya satu opsi
                    _sajianCtx.computedPrice = onsCount * _sajianCtx.hargaPerOns;
                    document.getElementById('sajian-menu-price').innerText = 'Rp ' + _sajianCtx.computedPrice.toLocaleString('id-ID');
                }
            }
        }

        function selectOnsValue(idKey, value) {
            if (!value) {
                _sajianCtx.selectedOns = null;
                _sajianCtx.computedPrice = null;
                document.getElementById('sajian-menu-price').innerText = 'Rp ' + _sajianCtx.price.toLocaleString('id-ID');
                return;
            }
            _sajianCtx.selectedOns = value;
            // Ekstrak jumlah ons dari value: format "Kecil - 2 ons"
            const match = value.match(/(\d+)\s*ons/);
            if (match) {
                const onsCount = parseInt(match[1]);
                _sajianCtx.computedPrice = onsCount * _sajianCtx.hargaPerOns;
                document.getElementById('sajian-menu-price').innerText = 'Rp ' + _sajianCtx.computedPrice.toLocaleString('id-ID');
            }
        }

        function pilihOpsiOns(value) {
            _sajianCtx.selectedOns = value || null;
        }

        function tutupSajian() {
            document.getElementById('sajian-overlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        function tutupSajianLuar(event) {
            if (event.target === document.getElementById('sajian-overlay')) tutupSajian();
        }

        function konfirmasiSajian() {
            const { id, name, price, computedPrice, btn, selectedOns } = _sajianCtx;
            const idx = _sajianCtx.pilihanIdx;
            
            let sajianNama = null;
            const hasSajianList = document.querySelectorAll('.sajian-item').length > 0;
            if (hasSajianList) {
                if (idx === null) return;
                const el = document.getElementById('sopt-' + idx);
                sajianNama = el ? el.querySelector('.sajian-option-name').innerText : '';
            }

            // Gunakan computedPrice jika ada ons, jika tidak gunakan harga dasar
            const finalPrice = (selectedOns && computedPrice) ? computedPrice : price;

            tutupSajian();
            addToCart(id, name, finalPrice, sajianNama, selectedOns, btn);
        }

        function selectTab(id, el) {
            document.querySelectorAll('.cat-tab').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.category-section').forEach(s => s.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('cat-' + id).classList.add('active');
            scrollTabIntoView(el);
            document.getElementById('scroll-area').scrollTop = 0;
        }

        function scrollTabIntoView(el) {
            const tabs = document.getElementById('cat-tabs');
            const tabLeft = el.offsetLeft;
            const tabWidth = el.offsetWidth;
            const containerWidth = tabs.offsetWidth;
            tabs.scrollTo({ left: tabLeft - (containerWidth / 2) + (tabWidth / 2), behavior: 'smooth' });
        }

        function addToCart(id, name, price, sajian, ons, btn) {
            // Key cart: id_sajian_ons (pisahkan item jika sajian atau ons beda)
            const key = (sajian || ons) ? `${id}_${sajian || ''}_${ons || ''}` : id;
            if (cart[key]) {
                cart[key].qty += 1;
            } else {
                cart[key] = { id, name, price, qty: 1, sajian: sajian || null, ons: ons || null };
            }
            if (btn) {
                let totalMenuQty = 0;
                Object.values(cart).forEach(item => {
                    if (item.id === id) {
                        totalMenuQty += item.qty;
                    }
                });
                const menuBtn = document.getElementById(`btn-${id}`);
                if (menuBtn) {
                    menuBtn.classList.add('in-cart');
                    menuBtn.innerText = totalMenuQty;
                }
            }
            updateUI();
        }

        function updateUI() {
            const items = Object.values(cart);
            const count = items.reduce((s, i) => s + i.qty, 0);
            const total = items.reduce((s, i) => s + i.price * i.qty, 0);
            document.getElementById('cart-count').innerText = count;
            document.getElementById('cart-count-top').innerText = count;
            document.getElementById('cart-total').innerText = total.toLocaleString('id-ID');
            const footer = document.getElementById('footer-cart');
            if (count > 0) {
                footer.classList.remove('hidden');
            } else {
                footer.classList.add('hidden');
            }
        }

        function bukaDetail() {
            renderDetailList();
            document.getElementById('detail-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function tutupDetail() {
            document.getElementById('detail-overlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        function tutupDetailLuar(event) {
            if (event.target === document.getElementById('detail-overlay')) {
                tutupDetail();
            }
        }

        function renderDetailList() {
            const list = document.getElementById('detail-list');
            const entries = Object.entries(cart);

            if (entries.length === 0) {
                list.innerHTML = `
                    <div class="detail-empty">
                        <div class="emoji">🛒</div>
                        <p>Belum ada pesanan</p>
                    </div>`;
                document.getElementById('detail-total-amount').innerText = 'Rp 0';
                return;
            }

            let html = '';
            let total = 0;

            entries.forEach(([id, item]) => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                const sajianTag = item.sajian
                    ? `<span style="display:inline-block;margin-top:2px;font-size:10px;background:rgba(227,28,35,0.18);color:#7a5c00;font-weight:700;border-radius:8px;padding:2px 8px;">${item.sajian}</span>`
                    : '';
                const onsTag = item.ons
                    ? `<span style="display:inline-block;margin-top:2px;margin-left:4px;font-size:10px;background:rgba(40,167,69,0.18);color:#155724;font-weight:700;border-radius:8px;padding:2px 8px;">${item.ons}</span>`
                    : '';
                html += `
                <div class="detail-item" id="detail-item-${id}">
                    <div class="detail-item-emoji">🍽</div>
                    <div class="detail-item-info">
                        <div class="detail-item-name">${item.name}</div>
                        ${sajianTag}
                        ${onsTag}
                        <div class="detail-item-meta" style="margin-top:3px;">Rp ${item.price.toLocaleString('id-ID')} / porsi</div>
                    </div>
                    <div class="detail-item-qty-ctrl">
                        <div class="detail-qty-btn minus" onclick="ubahQty('${id}', -1)">−</div>
                        <span class="detail-qty-num" id="dqty-${id}">${item.qty}</span>
                        <div class="detail-qty-btn plus" onclick="ubahQty('${id}', 1)">+</div>
                    </div>
                    <div class="detail-item-price" id="dprice-${id}">Rp ${subtotal.toLocaleString('id-ID')}</div>
                </div>`;
            });

            list.innerHTML = html;
            document.getElementById('detail-total-amount').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        function ubahQty(key, delta) {
            if (!cart[key]) return;
            cart[key].qty += delta;

            const baseId = cart[key].id; // original ID for buttons

            if (cart[key].qty <= 0) {
                delete cart[key];
                
                // Hitung total qty tersisa untuk baseId ini (dari semua variasi)
                let totalMenuQty = 0;
                Object.values(cart).forEach(item => {
                    if (item.id === baseId) {
                        totalMenuQty += item.qty;
                    }
                });

                const numericId = typeof baseId === 'string' && baseId.startsWith('p') ? baseId.slice(1) : baseId;
                const btn = document.getElementById('btn-' + baseId) || document.getElementById('pbtn-' + numericId);
                if (btn) {
                    if (totalMenuQty > 0) {
                        btn.innerText = totalMenuQty;
                    } else {
                        btn.classList.remove('in-cart');
                        btn.innerText = '+';
                    }
                }
                
                const el = document.getElementById('detail-item-' + key);
                if (el) el.remove();
            } else {
                const qtyEl = document.getElementById('dqty-' + key);
                const priceEl = document.getElementById('dprice-' + key);
                if (qtyEl) qtyEl.innerText = cart[key].qty;
                if (priceEl) priceEl.innerText = 'Rp ' + (cart[key].price * cart[key].qty).toLocaleString('id-ID');
                
                // Hitung total qty untuk baseId ini (dari semua variasi)
                let totalMenuQty = 0;
                Object.values(cart).forEach(item => {
                    if (item.id === baseId) {
                        totalMenuQty += item.qty;
                    }
                });

                const numericId = typeof baseId === 'string' && baseId.startsWith('p') ? baseId.slice(1) : baseId;
                const btn = document.getElementById('btn-' + baseId) || document.getElementById('pbtn-' + numericId);
                if (btn) btn.innerText = totalMenuQty;
            }

            // recalc total
            const items = Object.values(cart);
            if (items.length === 0) {
                renderDetailList();
            } else {
                const total = items.reduce((s, i) => s + i.price * i.qty, 0);
                document.getElementById('detail-total-amount').innerText = 'Rp ' + total.toLocaleString('id-ID');
            }
            updateUI();
        }

        let selectedPaymentMethod = null;
        let placedOrderId = null;      // order ID returned after store()

        function bukaPayment() {
            const items = Object.values(cart);
            const total = items.reduce((s, i) => s + i.price * i.qty, 0);
            document.getElementById('payment-total-amount').innerText = 'Rp ' + total.toLocaleString('id-ID');

            pilihMetode('tunai'); // default tunai

            document.getElementById('payment-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function tutupPayment() {
            document.getElementById('payment-overlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        function pilihMetode(method) {
            selectedPaymentMethod = method;

            document.querySelectorAll('.payment-method-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('method-' + method).classList.add('active');

            document.getElementById('details-transfer').classList.remove('active');
            document.getElementById('details-qris').classList.remove('active');
            document.getElementById('details-tunai').classList.remove('active');
            document.getElementById('payment-warning').style.display = 'none';

            if (method === 'transfer') {
                document.getElementById('details-transfer').classList.add('active');
                document.getElementById('payment-warning').style.display = 'block';
            } else if (method === 'qris') {
                document.getElementById('details-qris').classList.add('active');
            } else if (method === 'tunai') {
                document.getElementById('details-tunai').classList.add('active');
            }
        }


        async function submitOrder() {
            const items = Object.values(cart);
            if (items.length === 0) return;

            const btn = document.getElementById('btn-submit-order');
            btn.disabled = true;

            try {
                // ── STEP 1: Place the order ──────────────────────────────────
                btn.innerText = '⏳ Menyimpan Pesanan...';

                const orderResp = await fetch('/orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        table_number: '{{ $table }}',
                        items: items,
                        payment_method: selectedPaymentMethod
                    })
                });

                const orderData = await orderResp.json();

                if (!orderResp.ok || !orderData.success) {
                    alert('Gagal mengirim pesanan: ' + (orderData.message || 'Error tidak diketahui'));
                    return;
                }

                placedOrderId = orderData.order_id;

                // ── STEP 2: Tidak ada upload OCR lagi ──────────
                // Menunggu kasir untuk approve


                // ── STEP 3: Show waiting overlay & start polling ────────────
                tutupPayment();
                bukaWaiting(placedOrderId);


            } catch (err) {
                alert('Terjadi kesalahan jaringan.');
                console.error(err);
            } finally {
                btn.disabled = false;
                btn.innerText = '✓ Konfirmasi Bayar';
            }
        }

        function generateInvoiceNumber(orderId) {
            const date = new Date();
            const yyyy = date.getFullYear();
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const dd = String(date.getDate()).padStart(2, '0');
            // Adding a random hex string to simulate exactly what the user picture showed
            const randomHex = Math.random().toString(16).substring(2, 10).toUpperCase() + 'FEE22E6'; 
            return `INV-${yyyy}${mm}${dd}-${randomHex}`;
        }

        function formatDateTime() {
            const date = new Date();
            const dd = String(date.getDate()).padStart(2, '0');
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const yyyy = date.getFullYear();
            const hh = String(date.getHours()).padStart(2, '0');
            const min = String(date.getMinutes()).padStart(2, '0');
            return `${dd}/${mm}/${yyyy} ${hh}:${min}`;
        }

        function buildReceiptHTML(orderId, orderData) {
            const storeName = '{{ $store ? addslashes($store->name) : "RESTO" }}';
            // In a real app we'd have store address/phone in the DB. We'll use mocked data like in the photo.
            const storeAddress = 'Jl. Suka Ngopi No. 123, Kota Anda<br>Telp: 0812-3456-7890'; 
            const logoPath = '{{ $store && $store->logo ? asset("storage/" . $store->logo) : "" }}';
            
            const methodUpper = (orderData && orderData.payment_method) ? orderData.payment_method.toUpperCase() : 'UNKNOWN';
            const invoiceNo = generateInvoiceNumber(orderId);
            const dateTime = (orderData && orderData.created_at) ? orderData.created_at : formatDateTime();
            const tableNo = (orderData && orderData.table_number) ? orderData.table_number : '{{ $table }}';

            let logoImg = logoPath ? `<img src="${logoPath}" class="rcpt-logo" alt="Logo">` : `<div class="rcpt-logo" style="background:#ddd;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:24px;">R</div>`;

            let itemsHtml = '';
            let total = 0;

            const itemsSource = (orderData && orderData.items) ? orderData.items : Object.values(cart);

            itemsSource.forEach(item => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                
                let itemName = item.name;
                let details = [];
                if (item.sajian) details.push(item.sajian);
                if (item.ons) details.push(item.ons);
                if (details.length > 0) {
                    itemName += ` (${details.join(', ')})`;
                }

                itemsHtml += `
                <div class="rcpt-item">
                    <div class="rcpt-item-name">${itemName}</div>
                    <div class="rcpt-item-calc">
                        <span>${item.qty}x &nbsp; Rp ${parseInt(item.price).toLocaleString('id-ID')}</span>
                        <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                </div>`;
            });

            const finalTotal = (orderData && orderData.total_price) ? orderData.total_price : total;

            return `
                <div class="rcpt-header">
                    ${logoImg}
                    <div class="rcpt-store-name">${storeName}</div>
                    <div class="rcpt-store-address">${storeAddress}</div>
                </div>

                <div class="rcpt-meta">
                    <div class="left">
                        <span>${dateTime}</span>
                        <span>Kasir: admin</span>
                        <span>Meja: ${tableNo}</span>
                    </div>
                    <div class="right">
                        <span>${invoiceNo}</span>
                        <span>${methodUpper}</span>
                    </div>
                </div>

                <div class="rcpt-divider"></div>
                ${itemsHtml}
                <div class="rcpt-divider"></div>

                <div class="rcpt-total-row">
                    <span>TOTAL</span>
                    <span>Rp ${parseInt(finalTotal).toLocaleString('id-ID')}</span>
                </div>

                <div class="rcpt-footer">
                    Terima Kasih Atas Kunjungan Anda!<br>
                    WiFi: Resto_Guest / Pass: enakbanget
                </div>
            `;
        }

        function bukaSuccess(orderId, orderData = null) {
            document.getElementById('receipt-panel').innerHTML = buildReceiptHTML(orderId, orderData);
            document.getElementById('success-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function tutupSuccess() {
            document.getElementById('success-overlay').classList.remove('open');
            document.body.style.overflow = '';
            
            // Reload page to reset state if needed, or just leave it
            window.location.reload();
        }

        let pollingInterval = null;

        function bukaWaiting(orderId) {
            document.getElementById('waiting-overlay').classList.add('open');
            document.body.style.overflow = 'hidden';
            
            // Mulai polling setiap 3 detik
            pollingInterval = setInterval(async () => {
                try {
                    const res = await fetch(`/orders/${orderId}/status`);
                    if (!res.ok) return;
                    const data = await res.json();
                    
                    if (data.success && (data.payment_status === 'paid' || data.status === 'processing' || data.status === 'done' || data.status === 'ready')) {
                        clearInterval(pollingInterval);
                        tutupWaiting();
                        bukaSuccess(orderId, data);
                    }
                } catch (err) {
                    console.error('Polling error', err);
                }
            }, 3000);
        }

        function tutupWaiting() {
            document.getElementById('waiting-overlay').classList.remove('open');
            document.body.style.overflow = '';
            if (pollingInterval) clearInterval(pollingInterval);
        }

        // ── SERVICE WORKER REGISTRATION ──
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('Service Worker registered!'))
                    .catch(err => console.log('Service Worker registration failed:', err));
            });
        }
    </script>
</body>
</html>
