<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gizera Backend System — Backend Portal</title>
    <link rel="icon" href="{{ asset('images/gizera-logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js-motion');
        }
    </script>
    <style>
        :root {
            --gizera-primary: #2563EB;
            --gizera-primary-deep: #1D4ED8;
            --gizera-accent: #38BDF8;
            --gizera-bg: #EAF2FF;
            --gizera-glass-surface: rgba(255, 255, 255, 0.72);
            --gizera-glass-border: rgba(255, 255, 255, 0.88);
            --gizera-text-main: #0F172A;
            --gizera-text-secondary: #475569;
            --gizera-text-muted: #64748B;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Golos Text', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--gizera-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.12) 0px, transparent 48%),
                radial-gradient(at 100% 0%, rgba(56, 189, 248, 0.14) 0px, transparent 45%),
                radial-gradient(at 50% 100%, rgba(29, 78, 216, 0.09) 0px, transparent 50%),
                linear-gradient(135deg, #EEF5FF 0%, #E3EFFF 50%, #EAF2FF 100%);
            background-attachment: fixed;
            color: var(--gizera-text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Header */
        .site-header {
            padding: 1.25rem 0;
        }

        .header-glass {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.75rem 1.25rem;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 1.125rem;
            box-shadow: 0 4px 24px 0 rgba(29, 78, 216, 0.06);
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            text-decoration: none;
        }

        .brand-logo-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1D4ED8, #2563EB);
            padding: 0.45rem 0.85rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
        }

        .brand-logo-box img {
            height: 1.5rem;
            width: auto;
            display: block;
            filter: brightness(0) invert(1);
        }

        .portal-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gizera-primary-deep);
            background: rgba(37, 99, 235, 0.09);
            border: 1px solid rgba(37, 99, 235, 0.18);
            padding: 0.3rem 0.65rem;
            border-radius: 9999px;
        }

        .header-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #FFFFFF;
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            padding: 0.6rem 1.15rem;
            border-radius: 0.75rem;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            white-space: nowrap;
        }

        .header-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.32);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 2rem 0 3.5rem;
        }

        /* Hero Section */
        .hero-card {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 1.5rem;
            padding: 3.25rem 2.75rem;
            box-shadow: 0 12px 36px -6px rgba(29, 78, 216, 0.09), 0 4px 12px -2px rgba(29, 78, 216, 0.04);
            margin-bottom: 2rem;
        }

        .hero-glow-1 {
            position: absolute;
            top: -5rem;
            right: -4rem;
            width: 18rem;
            height: 18rem;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-glow-2 {
            position: absolute;
            bottom: -6rem;
            left: -4rem;
            width: 16rem;
            height: 16rem;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.14) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .hero-logo-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gizera-primary-deep);
            background: rgba(239, 246, 255, 0.9);
            border: 1px solid rgba(191, 219, 254, 0.9);
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
        }

        .hero-title {
            font-size: clamp(2rem, 4vw, 2.75rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.15;
            color: var(--gizera-text-main);
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            font-size: 1.0625rem;
            font-weight: 500;
            color: var(--gizera-text-secondary);
            line-height: 1.65;
            margin-bottom: 0.5rem;
        }

        .hero-description {
            font-size: 0.9375rem;
            color: var(--gizera-text-muted);
            line-height: 1.65;
            margin-bottom: 2rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.875rem;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #FFFFFF;
            background: linear-gradient(135deg, #2563EB, #1D4ED8);
            padding: 0.8rem 1.5rem;
            border-radius: 0.875rem;
            text-decoration: none;
            box-shadow: 0 6px 20px -2px rgba(37, 99, 235, 0.32);
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -2px rgba(37, 99, 235, 0.38);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--gizera-text-main);
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(203, 213, 225, 0.85);
            padding: 0.8rem 1.5rem;
            border-radius: 0.875rem;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.2s ease, background-color 0.2s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            background: #FFFFFF;
            border-color: rgba(37, 99, 235, 0.4);
            color: var(--gizera-primary-deep);
        }

        /* Section Header */
        .section-heading-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 1.125rem;
        }

        .section-title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--gizera-text-main);
            letter-spacing: -0.01em;
        }

        .section-caption {
            font-size: 0.8125rem;
            color: var(--gizera-text-muted);
        }

        /* Overview Grid */
        .overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 1.125rem;
            padding: 1.5rem;
            box-shadow: 0 4px 16px -2px rgba(29, 78, 216, 0.05);
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -4px rgba(37, 99, 235, 0.12), 0 4px 8px -2px rgba(29, 78, 216, 0.04);
            border-color: rgba(37, 99, 235, 0.35);
        }

        .card-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(37, 99, 235, 0.1);
            color: var(--gizera-primary);
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gizera-text-main);
            margin-bottom: 0.45rem;
        }

        .card-text {
            font-size: 0.875rem;
            color: var(--gizera-text-secondary);
            line-height: 1.6;
        }

        .card-meta {
            display: inline-block;
            margin-top: 0.875rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gizera-primary-deep);
            background: rgba(239, 246, 255, 0.95);
            border: 1px solid rgba(191, 219, 254, 0.85);
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
        }

        /* System Status */
        .status-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 1.125rem;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 4px 16px -2px rgba(29, 78, 216, 0.05);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .status-left {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .status-dot {
            width: 0.6875rem;
            height: 0.6875rem;
            border-radius: 9999px;
            flex-shrink: 0;
            background-color: #94A3B8;
        }

        .status-dot.checking {
            background-color: #38BDF8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.2);
        }

        .status-dot.operational {
            background-color: #10B981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
        }

        .status-dot.unavailable {
            background-color: #EF4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
        }

        .status-title {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--gizera-text-main);
        }

        .status-detail {
            font-size: 0.8125rem;
            color: var(--gizera-text-muted);
            margin-top: 0.15rem;
        }

        .status-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .status-pill {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.35rem 0.8rem;
            border-radius: 9999px;
            background: rgba(241, 245, 249, 0.9);
            color: #475569;
            border: 1px solid rgba(203, 213, 225, 0.7);
        }

        .status-pill.operational {
            background: rgba(236, 253, 245, 0.95);
            color: #047857;
            border-color: rgba(167, 243, 208, 0.9);
        }

        .status-pill.unavailable {
            background: rgba(254, 242, 242, 0.95);
            color: #B91C1C;
            border-color: rgba(254, 202, 202, 0.9);
        }

        .status-endpoint {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.75rem;
            color: var(--gizera-text-muted);
            background: rgba(241, 245, 249, 0.8);
            padding: 0.3rem 0.6rem;
            border-radius: 0.5rem;
        }

        /* Footer */
        .site-footer {
            padding: 1.5rem 0 2rem;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(191, 219, 254, 0.75);
            font-size: 0.8125rem;
            color: var(--gizera-text-muted);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--gizera-text-secondary);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .overview-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .header-glass {
                padding: 0.7rem 0.95rem;
            }

            .portal-label {
                display: none;
            }

            .hero-card {
                padding: 2rem 1.4rem;
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
                justify-content: center;
            }

            .status-card {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* Global Motion & Scroll Reveal (Progressive Enhancement) */
        .js-motion [data-reveal] {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 320ms cubic-bezier(0.16, 1, 0.3, 1),
                        transform 320ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .js-motion [data-reveal].is-revealed {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .js-motion [data-reveal] {
                opacity: 1;
                transform: none;
                transition: none;
            }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-glass">
                <a href="{{ route('home') }}" class="brand-group">
                    <span class="brand-logo-box">
                        <img src="{{ asset('images/gizera-logo.png') }}" alt="Gizera">
                    </span>
                    <span class="portal-label">BACKEND PORTAL</span>
                </a>

                <a href="{{ url('/admin') }}" class="header-cta">
                    <span>CMS Access</span>
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <!-- Hero Section -->
            <section class="hero-card" data-reveal>
                <div class="hero-glow-1"></div>
                <div class="hero-glow-2"></div>

                <div class="hero-inner">
                    <div class="hero-logo-row">
                        <span class="hero-badge">GIZERA BACKEND SYSTEM</span>
                    </div>

                    <h1 class="hero-title">Gizera Backend System</h1>

                    <p class="hero-subtitle">
                        Centralized backend infrastructure and content management system.
                    </p>
                    <p class="hero-description">
                        Platform ini menjadi pusat layanan REST API dan panel administrasi Filament CMS yang menggerakkan website publik Gizera, pengelolaan konten editorial, studi kasus, serta interaksi klien.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ url('/admin') }}" class="btn-primary">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span>Open CMS Dashboard</span>
                        </a>

                        <a href="{{ url('/api/v1/health') }}" class="btn-secondary">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>API Health Check</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- System Overview -->
            <section aria-labelledby="overview-heading">
                <div class="section-heading-row">
                    <h2 id="overview-heading" class="section-title">System Overview</h2>
                    <span class="section-caption">Core Modules &amp; Services</span>
                </div>

                <div class="overview-grid">
                    <article class="glass-card" data-reveal>
                        <div class="card-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="card-title">REST API</h3>
                        <p class="card-text">
                            Laravel-powered backend services delivering structured JSON endpoints for the public Gizera web application.
                        </p>
                        <span class="card-meta">API Version: v1</span>
                    </article>

                    <article class="glass-card" data-reveal>
                        <div class="card-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="card-title">Content Management</h3>
                        <p class="card-text">
                            Manage articles, categories, case studies, industries, and editorial workflows through Filament CMS.
                        </p>
                        <span class="card-meta">Filament CMS</span>
                    </article>

                    <article class="glass-card" data-reveal>
                        <div class="card-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="card-title">Communication Management</h3>
                        <p class="card-text">
                            Manage inbound contact messages, follow-up statuses, and newsletter subscribers in one workspace.
                        </p>
                        <span class="card-meta">Leads &amp; Subscribers</span>
                    </article>
                </div>
            </section>

            <!-- System Status -->
            <section aria-labelledby="status-heading">
                <div class="section-heading-row">
                    <h2 id="status-heading" class="section-title">System Status</h2>
                    <span class="section-caption">Live API Health Monitoring</span>
                </div>

                <div class="status-card" id="system-status-card" data-reveal>
                    <div class="status-left">
                        <span class="status-dot checking" id="api-status-dot" aria-hidden="true"></span>
                        <div>
                            <div class="status-title" id="api-status-title">Gizera Public API (v1)</div>
                            <div class="status-detail" id="api-status-detail">Checking endpoint availability...</div>
                        </div>
                    </div>

                    <div class="status-right">
                        <span class="status-endpoint">/api/v1/health</span>
                        <span class="status-pill" id="api-status-pill">Checking</span>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div class="footer-brand">
                    <span>Gizera</span>
                    <span>&middot;</span>
                    <span>Backend Portal</span>
                </div>
                <div>
                    &copy; {{ date('Y') }} Gizera. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const revealTargets = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

                revealTargets.forEach((el) => observer.observe(el));
            } else {
                revealTargets.forEach((el) => el.classList.add('is-revealed'));
            }

            const dot = document.getElementById('api-status-dot');
            const detail = document.getElementById('api-status-detail');
            const pill = document.getElementById('api-status-pill');

            const setUnavailable = (reason) => {
                dot.className = 'status-dot unavailable';
                pill.className = 'status-pill unavailable';
                pill.textContent = 'Unavailable';
                detail.textContent = reason;
            };

            try {
                const start = performance.now();
                const response = await fetch('{{ url('/api/v1/health') }}', {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store',
                });

                if (!response.ok) {
                    setUnavailable(`Health endpoint returned HTTP ${response.status}.`);
                    return;
                }

                const payload = await response.json();
                const latency = Math.round(performance.now() - start);

                if (payload && payload.success === true) {
                    dot.className = 'status-dot operational';
                    pill.className = 'status-pill operational';
                    pill.textContent = 'Operational';
                    detail.textContent = `${payload.message || 'Gizera API is running'} (${latency} ms)`;
                } else {
                    setUnavailable('Health endpoint returned an unexpected payload.');
                }
            } catch (error) {
                setUnavailable('Unable to reach the API health endpoint.');
            }
        });
    </script>
</body>
</html>
