<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ==========================================================================
       GIZERA MODERN LIGHT GLASSMORPHISM DESIGN SYSTEM
       Theme: WHITE GLASSMORPHISM ON SOFT BLUE GIZERA BACKGROUND
       Primary Blue: #2563EB | Deep Blue: #1D4ED8 | Accent Blue: #38BDF8
       Background: #EAF2FF (with soft blue ambient gradient)
       Glass Surface: rgba(255, 255, 255, 0.68) | Glass Border: rgba(255, 255, 255, 0.85)
       Text: #0F172A (Slate-900) / #64748B (Slate-500)
       ========================================================================== */

    :root {
        --gizera-primary: #2563EB;
        --gizera-primary-deep: #1D4ED8;
        --gizera-accent: #38BDF8;
        --gizera-bg: #EAF2FF;
        --gizera-glass-surface: rgba(255, 255, 255, 0.68);
        --gizera-glass-border: rgba(255, 255, 255, 0.85);
        --gizera-text-main: #0F172A;
        --gizera-text-muted: #64748B;
        font-family: 'Golos Text', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }

    /* Base Body & Layout background with Soft Blue Gizera gradient */
    body, .fi-body, .fi-layout {
        font-family: 'Golos Text', 'Inter', sans-serif !important;
        background-color: #EAF2FF !important;
            radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.12) 0px, transparent 48%),
            radial-gradient(at 100% 0%, rgba(56, 189, 248, 0.14) 0px, transparent 45%),
            radial-gradient(at 50% 100%, rgba(29, 78, 216, 0.09) 0px, transparent 50%),
            linear-gradient(135deg, #EEF5FF 0%, #E3EFFF 50%, #EAF2FF 100%) !important;
        background-attachment: fixed !important;
        color: #0F172A !important;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* ==========================================================================
       ICON CONSTRAINTS (PREVENT GIANT SVG BALLOONING)
       ========================================================================== */
    .fi-icon,
    .fi-icon svg,
    .fi-btn-icon,
    .fi-btn-icon svg,
    .fi-sidebar-item-icon,
    .fi-sidebar-item-icon svg {
        max-width: 1.25rem !important;
        max-height: 1.25rem !important;
        flex-shrink: 0 !important;
    }

    .fi-wi-stats-overview-stat .fi-icon,
    .fi-wi-stats-overview-stat .fi-icon svg,
    .fi-wi-stats-overview-stat-description svg,
    .fi-wi-stats-overview-stat-description .fi-icon {
        width: 1rem !important;
        height: 1rem !important;
        max-width: 1rem !important;
        max-height: 1rem !important;
        display: inline-block !important;
        vertical-align: middle !important;
        flex-shrink: 0 !important;
    }

    .fi-wi-welcome svg,
    .fi-wi-activity svg,
    .fi-wi-quick-actions svg {
        max-width: 1.5rem !important;
        max-height: 1.5rem !important;
        flex-shrink: 0 !important;
    }

    /* ==========================================================================
       SIDEBAR & TOPBAR (WHITE GLASSMORPHISM)
       ========================================================================== */
    .fi-sidebar {
        background: rgba(255, 255, 255, 0.72) !important;
        backdrop-filter: blur(20px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
        border-right: 1px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow: 4px 0 24px 0 rgba(29, 78, 216, 0.05) !important;
    }

    .fi-sidebar-header {
        border-bottom: 1px solid rgba(219, 234, 254, 0.8) !important;
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
        /* Blue gradient background so the white logo is visible */
        background: linear-gradient(135deg, #1D4ED8, #2563EB) !important;
        border-radius: 0.75rem !important;
        margin: 0.5rem !important;
    }

    .fi-sidebar-header img {
        transition: transform 0.2s ease;
        /* Ensure white logo pops on blue background */
        filter: brightness(0) invert(1) !important;
        opacity: 1 !important;
    }

    .fi-sidebar-header:hover img {
        transform: scale(1.02);
    }

    .fi-sidebar-nav-groups {
        gap: 0.5rem !important;
    }

    .fi-sidebar-group-label {
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.06em !important;
        color: #64748B !important;
    }

    .fi-sidebar-item {
        margin: 2px 4px !important;
    }

    .fi-sidebar-item-btn {
        border-radius: 0.75rem !important;
        padding: 0.6rem 0.85rem !important;
        font-weight: 500 !important;
        color: #475569 !important;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .fi-sidebar-item-btn:hover {
        background: rgba(239, 246, 255, 0.9) !important;
        color: #2563EB !important;
        transform: translateX(2px);
    }

    /* Active Sidebar Navigation Item */
    .fi-sidebar-item-active .fi-sidebar-item-btn,
    .fi-sidebar-item-btn[aria-current="page"] {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.14), rgba(56, 189, 248, 0.08)) !important;
        color: #1D4ED8 !important;
        font-weight: 600 !important;
        border: 1px solid rgba(37, 99, 235, 0.25) !important;
        box-shadow: 0 2px 8px -2px rgba(37, 99, 235, 0.15) !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-icon,
    .fi-sidebar-item-btn[aria-current="page"] .fi-sidebar-item-icon {
        color: #2563EB !important;
    }

    .fi-topbar {
        background: rgba(255, 255, 255, 0.75) !important;
        backdrop-filter: blur(16px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(16px) saturate(180%) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.85) !important;
        box-shadow: 0 4px 20px -2px rgba(29, 78, 216, 0.05) !important;
    }

    /* Logo in topbar — keep same blue background treatment */
    .fi-topbar .fi-logo,
    .fi-topbar [class*="fi-logo"] {
        background: linear-gradient(135deg, #1D4ED8, #2563EB) !important;
        border-radius: 0.5rem !important;
        padding: 0.35rem 0.75rem !important;
    }

    .fi-topbar .fi-logo img,
    .fi-topbar [class*="fi-logo"] img {
        filter: brightness(0) invert(1) !important;
        opacity: 1 !important;
    }

    .fi-header-heading {
        color: #0F172A !important;
        font-weight: 700 !important;
        letter-spacing: -0.02em !important;
    }

    /* Breadcrumbs */
    .fi-breadcrumbs-item-label {
        font-size: 0.8125rem !important;
        font-weight: 500 !important;
        color: #64748B !important;
    }

    /* ==========================================================================
       SECTIONS, CARDS & CONTAINERS (WHITE GLASSMORPHISM SURFACES)
       ========================================================================== */

    /* Apply glassmorphism to table containers, form sections, general sections */
    .fi-ta-ctn,
    .fi-wi-welcome,
    .fi-wi-activity,
    .fi-wi-quick-actions {
        background: rgba(255, 255, 255, 0.68) !important;
        backdrop-filter: blur(16px) saturate(160%) !important;
        -webkit-backdrop-filter: blur(16px) saturate(160%) !important;
        border: 1px solid rgba(255, 255, 255, 0.85) !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 28px -4px rgba(29, 78, 216, 0.06), 0 4px 10px -2px rgba(29, 78, 216, 0.04) !important;
    }

    /* General fi-section gets translucent glass surface WITHOUT backdrop-filter
       so child dropdowns & date-picker popups are never trapped in a lower
       stacking context behind sibling cards (e.g. Publikasi vs Gambar Thumbnail). */
    .fi-section {
        background: rgba(255, 255, 255, 0.86) !important;
        border: 1px solid rgba(255, 255, 255, 0.92) !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 28px -4px rgba(29, 78, 216, 0.06), 0 4px 10px -2px rgba(29, 78, 216, 0.04) !important;
        overflow: visible !important;
    }

    /* Elevate the section containing an open/focused control so absolute popups
       (Select dropdown, DateTimePicker panel) always render above sibling cards. */
    .fi-section:focus-within {
        position: relative !important;
        z-index: 30 !important;
    }

    /* Stats overview: make the section wrapper transparent — individual stat cards have their own glass surface */
    .fi-wi-stats-overview .fi-section {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        border-radius: 0 !important;
    }

    /* Stats overview outer widget wrapper — also transparent */
    .fi-wi-stats-overview.fi-wi-widget {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
    }

    .fi-section-header {
        border-bottom: 1px solid rgba(219, 234, 254, 0.7) !important;
        padding: 1.15rem 1.5rem !important;
    }

    .fi-section-header-heading {
        color: #0F172A !important;
        font-weight: 700 !important;
        font-size: 1.05rem !important;
    }

    .fi-section-header-description {
        color: #64748B !important;
        font-size: 0.8125rem !important;
        margin-top: 0.2rem !important;
    }

    /* ==========================================================================
       DASHBOARD STATISTIC CARDS — GRID LAYOUT
       Filament v5 uses CSS custom properties (--cols-lg etc.) set inline via
       StatsOverviewWidget::$columns. We must NOT override grid-template-columns
       here as it conflicts with the CSS variable system. The $columns property
       in StatsOverviewWidget handles layout. We only add visual enhancements.
       ========================================================================== */

    /* Ensure stats section fills its full width */
    .fi-wi-stats-overview {
        width: 100% !important;
    }

    /* The fi-grid inside stats-overview should fill width */
    .fi-wi-stats-overview .fi-grid {
        width: 100% !important;
        gap: 1.25rem !important;
    }

    .fi-wi-stats-overview-stat {
        background: rgba(255, 255, 255, 0.75) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        border: 1px solid rgba(255, 255, 255, 0.9) !important;
        border-radius: 1rem !important;
        padding: 1.25rem 1.5rem !important;
        box-shadow: 0 4px 16px -2px rgba(29, 78, 216, 0.05) !important;
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease !important;
    }

    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 12px 24px -4px rgba(37, 99, 235, 0.12), 0 4px 8px -2px rgba(29, 78, 216, 0.04) !important;
        border-color: rgba(37, 99, 235, 0.35) !important;
    }

    .fi-wi-stats-overview-stat-label-ctn {
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
    }

    .fi-wi-stats-overview-stat-label {
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: #475569 !important;
        letter-spacing: 0.01em !important;
    }

    .fi-wi-stats-overview-stat-value {
        font-size: 2.15rem !important;
        font-weight: 700 !important;
        color: #0F172A !important;
        letter-spacing: -0.03em !important;
        line-height: 1.15 !important;
        margin-top: 0.35rem !important;
        margin-bottom: 0.25rem !important;
    }

    .fi-wi-stats-overview-stat-description {
        font-size: 0.8125rem !important;
        font-weight: 500 !important;
        color: #64748B !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.35rem !important;
    }

    /* ==========================================================================
       TABLES (HIGH CONTRAST & CLEAR READABILITY)
       ========================================================================== */
    .fi-ta-ctn {
        overflow: hidden !important;
    }

    .fi-ta-header {
        background: rgba(255, 255, 255, 0.65) !important;
        border-bottom: 1px solid rgba(219, 234, 254, 0.8) !important;
    }

    .fi-ta-table th {
        background: rgba(240, 247, 255, 0.9) !important;
        color: #475569 !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        border-bottom: 1px solid rgba(219, 234, 254, 0.9) !important;
        padding-top: 0.85rem !important;
        padding-bottom: 0.85rem !important;
    }

    .fi-ta-row {
        transition: background-color 0.15s ease !important;
    }

    .fi-ta-row:hover {
        background: rgba(235, 243, 255, 0.75) !important;
    }

    .fi-ta-cell {
        padding-top: 0.9rem !important;
        padding-bottom: 0.9rem !important;
    }

    /* ==========================================================================
       FORM INPUTS, SELECTS & RICH EDITOR
       ========================================================================== */
    .fi-input-wrp {
        background: rgba(255, 255, 255, 0.9) !important;
        border: 1px solid rgba(191, 219, 254, 0.9) !important;
        border-radius: 0.625rem !important;
        box-shadow: 0 1px 3px 0 rgba(29, 78, 216, 0.04) !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
    }

    .fi-input-wrp:focus-within {
        border-color: #2563EB !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18) !important;
    }

    .fi-input {
        color: #0F172A !important;
        font-size: 0.875rem !important;
    }

    .fi-fo-field-wrp-label span {
        font-size: 0.8125rem !important;
        font-weight: 600 !important;
        color: #1E293B !important;
    }

    .fi-fo-field-wrp-helper-text {
        font-size: 0.75rem !important;
        color: #64748B !important;
        line-height: 1.4 !important;
    }

    .fi-fo-select-wrp .fi-input-wrp,
    .fi-select-input {
        min-height: 2.75rem !important;
    }

    /* Keep FileUpload / FilePond previews cleanly contained inside narrow cards */
    .fi-fo-file-upload,
    .fi-fo-file-upload .filepond--root {
        max-width: 100% !important;
    }

    .fi-fo-file-upload .filepond--item-panel {
        border-radius: 0.75rem !important;
    }

    .fi-fo-file-upload img {
        max-width: 100% !important;
        object-fit: cover !important;
    }

    /* DateTimePicker popup panel: clean surface without clipping */
    .fi-fo-date-time-picker-panel {
        background: #ffffff !important;
        border: 1px solid rgba(191, 219, 254, 0.9) !important;
        border-radius: 0.875rem !important;
        box-shadow: 0 20px 40px -8px rgba(29, 78, 216, 0.14), 0 8px 16px -4px rgba(29, 78, 216, 0.06) !important;
        max-width: calc(100vw - 2rem) !important;
    }

    /* Ensure non-native select dropdowns never clip inside form sections */
    .fi-fo-select-wrp,
    .fi-fo-date-time-picker {
        overflow: visible !important;
    }

    .fi-fo-rich-editor {
        border-radius: 0.75rem !important;
        overflow: hidden !important;
        border: 1px solid rgba(191, 219, 254, 0.9) !important;
        background: rgba(255, 255, 255, 0.95) !important;
    }

    .fi-fo-rich-editor-toolbar {
        background: rgba(240, 247, 255, 0.95) !important;
        border-bottom: 1px solid rgba(219, 234, 254, 0.85) !important;
    }

    /* ==========================================================================
       BUTTONS & BADGES
       ========================================================================== */
    .fi-btn {
        border-radius: 0.625rem !important;
        font-weight: 600 !important;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .fi-btn-color-primary {
        background: linear-gradient(135deg, #2563EB, #1D4ED8) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px 0 rgba(37, 99, 235, 0.25) !important;
    }

    .fi-btn-color-primary:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 18px 0 rgba(37, 99, 235, 0.35) !important;
    }

    .fi-btn-color-primary:active {
        transform: translateY(0) !important;
    }

    .fi-badge {
        border-radius: 9999px !important;
        padding-left: 0.625rem !important;
        padding-right: 0.625rem !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em !important;
        font-size: 0.75rem !important;
    }

    /* ==========================================================================
       MODALS, DROPDOWNS & NOTIFICATIONS
       ========================================================================== */
    .fi-modal-window,
    .fi-dropdown-panel {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.9) !important;
        box-shadow: 0 20px 40px -8px rgba(29, 78, 216, 0.12), 0 8px 16px -4px rgba(29, 78, 216, 0.04) !important;
        border-radius: 1rem !important;
    }

    .fi-dropdown-list-item-btn {
        border-radius: 0.5rem !important;
        margin: 2px 4px !important;
        transition: background-color 0.15s ease !important;
    }

    .fi-dropdown-list-item-btn:hover {
        background: rgba(239, 246, 255, 0.9) !important;
    }

    .fi-no-notification {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.9) !important;
        border-radius: 1rem !important;
        box-shadow: 0 16px 32px -4px rgba(29, 78, 216, 0.1) !important;
    }

    .fi-pagination-nav {
        border-radius: 0.75rem !important;
    }

    /* ==========================================================================
       GIZERA CUSTOM WIDGETS DESIGN SYSTEM (STANDALONE GLASSMORPHISM)
       ========================================================================== */

    /* Transparent outer widget wrappers — inner cards provide the glass surface */
    .fi-wi-welcome-widget,
    .fi-wi-activity-widget,
    .fi-wi-quick-actions-widget {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    /* Grid column spanning overrides */
    .fi-wi-welcome-widget,
    .fi-wi-welcome {
        grid-column: 1 / -1 !important;
        width: 100% !important;
    }

    @media (min-width: 1024px) {
        .fi-wi-activity-widget {
            grid-column: span 2 / span 2 !important;
        }
        .fi-wi-quick-actions-widget {
            grid-column: span 1 / span 1 !important;
        }
    }

    @media (max-width: 1023px) {
        .fi-wi-welcome-widget,
        .fi-wi-welcome,
        .fi-wi-activity-widget,
        .fi-wi-quick-actions-widget {
            grid-column: 1 / -1 !important;
            width: 100% !important;
        }
    }

    /* --------------------------------------------------------------------------
       WIDGET 1: WELCOME ADMIN WIDGET (FULL WIDTH SPAN & HORIZONTAL ALIGNMENT)
       -------------------------------------------------------------------------- */
    .fi-wi-welcome {
        position: relative !important;
        overflow: hidden !important;
        padding: 1.75rem 2.25rem !important;
        border-radius: 1rem !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .fi-wi-welcome-inner {
        position: relative !important;
        z-index: 10 !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
        width: 100% !important;
    }

    @media (min-width: 1024px) {
        .fi-wi-welcome-inner {
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 2.5rem !important;
        }
    }

    .fi-wi-welcome-content {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.6rem !important;
        flex: 1 !important;
        min-width: 0 !important;
    }

    .fi-wi-welcome-date {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        padding: 0.35rem 0.85rem !important;
        border-radius: 9999px !important;
        background: rgba(239, 246, 255, 0.95) !important;
        border: 1px solid rgba(191, 219, 254, 0.95) !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        color: #1D4ED8 !important;
        width: fit-content !important;
        box-shadow: 0 1px 2px rgba(29, 78, 216, 0.05) !important;
    }

    .fi-wi-welcome-title {
        font-size: 1.75rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.025em !important;
        color: #0F172A !important;
        line-height: 1.25 !important;
        margin: 0 !important;
    }

    @media (min-width: 640px) {
        .fi-wi-welcome-title {
            font-size: 2rem !important;
        }
    }

    .fi-wi-welcome-name {
        background: linear-gradient(135deg, #2563EB 0%, #0284C7 100%) !important;
        -webkit-background-clip: text !important;
        -webkit-text-fill-color: transparent !important;
    }

    .fi-wi-welcome-desc {
        font-size: 0.875rem !important;
        line-height: 1.6 !important;
        color: #475569 !important;
        max-width: 50rem !important;
        margin: 0 !important;
    }

    .fi-wi-welcome-actions {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 0.85rem !important;
        flex-shrink: 0 !important;
    }

    @media (max-width: 639px) {
        .fi-wi-welcome-actions {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
        }
        .fi-wi-welcome-actions .fi-wi-btn-primary,
        .fi-wi-welcome-actions .fi-wi-btn-secondary {
            width: 100% !important;
            justify-content: center !important;
        }
    }

    .fi-wi-btn-primary {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important;
        padding: 0.7rem 1.35rem !important;
        border-radius: 0.75rem !important;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%) !important;
        color: #ffffff !important;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35), 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .fi-wi-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45) !important;
        color: #ffffff !important;
    }

    .fi-wi-btn-primary:active {
        transform: translateY(0) !important;
    }

    .fi-wi-btn-secondary {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important;
        padding: 0.7rem 1.35rem !important;
        border-radius: 0.75rem !important;
        background: rgba(255, 255, 255, 0.95) !important;
        color: #1E293B !important;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        border: 1px solid rgba(203, 213, 225, 0.95) !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04) !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .fi-wi-btn-secondary:hover {
        background: #ffffff !important;
        color: #2563EB !important;
        border-color: #93C5FD !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15) !important;
    }

    .fi-wi-btn-secondary:active {
        transform: translateY(0) !important;
    }

    .fi-wi-welcome-glow-1 {
        position: absolute !important;
        top: -4rem !important;
        right: -4rem !important;
        width: 14rem !important;
        height: 14rem !important;
        border-radius: 9999px !important;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%) !important;
        pointer-events: none !important;
        filter: blur(24px) !important;
    }

    .fi-wi-welcome-glow-2 {
        position: absolute !important;
        bottom: -3rem !important;
        left: -3rem !important;
        width: 12rem !important;
        height: 12rem !important;
        border-radius: 9999px !important;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, transparent 70%) !important;
        pointer-events: none !important;
        filter: blur(20px) !important;
    }

    /* --------------------------------------------------------------------------
       WIDGET 2: RECENT CONTENT ACTIVITY WIDGET (IMPROVED LEGIBILITY)
       -------------------------------------------------------------------------- */
    .fi-wi-activity {
        padding: 1.25rem 1.5rem !important;
        display: flex !important;
        flex-direction: column !important;
        height: 100% !important;
    }

    .fi-wi-activity-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding-bottom: 0.85rem !important;
        margin-bottom: 1rem !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
    }

    .fi-wi-activity-heading {
        font-size: 1.1rem !important;
        font-weight: 700 !important;
        color: #0F172A !important;
        margin: 0 !important;
        line-height: 1.3 !important;
    }

    .fi-wi-activity-subheading {
        font-size: 0.785rem !important;
        color: #64748B !important;
        margin-top: 0.2rem !important;
        margin-bottom: 0 !important;
    }

    .fi-wi-activity-link-all {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.35rem !important;
        padding: 0.35rem 0.75rem !important;
        border-radius: 0.5rem !important;
        background: rgba(239, 246, 255, 0.8) !important;
        border: 1px solid rgba(191, 219, 254, 0.8) !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        color: #2563EB !important;
        text-decoration: none !important;
        transition: all 0.15s ease !important;
    }

    .fi-wi-activity-link-all:hover {
        background: #DBEAFE !important;
        color: #1D4ED8 !important;
        border-color: #60A5FA !important;
    }

    .fi-wi-activity-list {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.65rem !important;
        flex: 1 !important;
    }

    .fi-wi-activity-card {
        display: flex !important;
        flex-direction: column !important;
        gap: 0.75rem !important;
        padding: 0.85rem 1rem !important;
        border-radius: 0.75rem !important;
        background: rgba(255, 255, 255, 0.75) !important;
        border: 1px solid rgba(226, 232, 240, 0.9) !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03) !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    @media (min-width: 640px) {
        .fi-wi-activity-card {
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 1rem !important;
        }
    }

    .fi-wi-activity-card:hover {
        background: #ffffff !important;
        border-color: #93C5FD !important;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08) !important;
        transform: translateY(-1px) !important;
    }

    .fi-wi-activity-card-left {
        display: flex !important;
        align-items: center !important;
        gap: 0.85rem !important;
        min-width: 0 !important;
        flex: 1 !important;
    }

    .fi-wi-activity-icon-badge {
        width: 2.5rem !important;
        height: 2.5rem !important;
        min-width: 2.5rem !important;
        min-height: 2.5rem !important;
        border-radius: 0.65rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: transform 0.2s ease !important;
    }

    .fi-wi-activity-card:hover .fi-wi-activity-icon-badge {
        transform: scale(1.05) !important;
    }

    .badge-icon-article {
        background: #EFF6FF !important;
        color: #2563EB !important;
        border: 1px solid #BFDBFE !important;
    }

    .badge-icon-case-study {
        background: #F0F9FF !important;
        color: #0284C7 !important;
        border: 1px solid #BAE6FD !important;
    }

    .fi-wi-activity-card-info {
        min-width: 0 !important;
        flex: 1 !important;
    }

    .fi-wi-activity-item-title {
        display: block !important;
        font-size: 0.9rem !important;
        font-weight: 600 !important;
        color: #0F172A !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        line-height: 1.4 !important;
        transition: color 0.15s ease !important;
    }

    .fi-wi-activity-card:hover .fi-wi-activity-item-title {
        color: #2563EB !important;
    }

    .fi-wi-activity-item-meta {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 0.45rem !important;
        margin-top: 0.3rem !important;
        font-size: 0.775rem !important;
        color: #475569 !important;
    }

    .meta-type-pill {
        display: inline-block !important;
        padding: 0.12rem 0.5rem !important;
        border-radius: 0.375rem !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.01em !important;
        text-transform: capitalize !important;
    }

    .meta-type-article {
        background: #EFF6FF !important;
        color: #1D4ED8 !important;
    }

    .meta-type-case-study {
        background: #F0F9FF !important;
        color: #0369A1 !important;
    }

    .meta-divider {
        color: #CBD5E1 !important;
        font-weight: bold !important;
    }

    .meta-category {
        max-width: 180px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        font-weight: 600 !important;
        color: #334155 !important;
    }

    .meta-time {
        color: #64748B !important;
        font-weight: 500 !important;
    }

    .fi-wi-activity-card-right {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 0.65rem !important;
        flex-shrink: 0 !important;
    }

    @media (min-width: 640px) {
        .fi-wi-activity-card-right {
            justify-content: flex-end !important;
        }
    }

    .fi-wi-status-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.35rem !important;
        padding: 0.25rem 0.65rem !important;
        border-radius: 9999px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        border-width: 1px !important;
        border-style: solid !important;
    }

    .status-dot {
        width: 0.375rem !important;
        height: 0.375rem !important;
        border-radius: 9999px !important;
    }

    .status-published {
        background: #ECFDF5 !important;
        color: #065F46 !important;
        border-color: #A7F3D0 !important;
    }
    .status-published .status-dot { background: #10B981 !important; }

    .status-scheduled {
        background: #FFFBEB !important;
        color: #92400E !important;
        border-color: #FDE68A !important;
    }
    .status-scheduled .status-dot { background: #F59E0B !important; }

    .status-draft {
        background: #F8FAFC !important;
        color: #475569 !important;
        border-color: #E2E8F0 !important;
    }
    .status-draft .status-dot { background: #94A3B8 !important; }

    .status-archived {
        background: #FFF1F2 !important;
        color: #9F1239 !important;
        border-color: #FECDD3 !important;
    }
    .status-archived .status-dot { background: #F43F5E !important; }

    .fi-wi-activity-edit-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 2rem !important;
        height: 2rem !important;
        border-radius: 0.5rem !important;
        background: #ffffff !important;
        border: 1px solid #E2E8F0 !important;
        color: #64748B !important;
        text-decoration: none !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: all 0.15s ease !important;
    }

    .fi-wi-activity-edit-btn:hover {
        background: #EFF6FF !important;
        border-color: #93C5FD !important;
        color: #2563EB !important;
        transform: scale(1.05) !important;
    }

    /* --------------------------------------------------------------------------
       WIDGET 3: QUICK ACTIONS WIDGET
       -------------------------------------------------------------------------- */
    .fi-wi-quick-actions {
        padding: 1.25rem 1.5rem !important;
        display: flex !important;
        flex-direction: column !important;
        height: 100% !important;
    }

    .fi-wi-qa-header {
        padding-bottom: 0.85rem !important;
        margin-bottom: 1rem !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
    }

    .fi-wi-qa-heading {
        font-size: 1.1rem !important;
        font-weight: 700 !important;
        color: #0F172A !important;
        margin: 0 !important;
        line-height: 1.3 !important;
    }

    .fi-wi-qa-subheading {
        font-size: 0.785rem !important;
        color: #64748B !important;
        margin-top: 0.2rem !important;
        margin-bottom: 0 !important;
    }

    .fi-wi-qa-list {
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        gap: 0.75rem !important;
        flex: 1 !important;
    }

    .fi-wi-qa-card {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 0.85rem 1rem !important;
        border-radius: 0.75rem !important;
        text-decoration: none !important;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        border-width: 1px !important;
        border-style: solid !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03) !important;
    }

    .fi-wi-qa-card:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.1) !important;
    }

    .fi-wi-qa-card-left {
        display: flex !important;
        align-items: center !important;
        gap: 0.85rem !important;
        min-width: 0 !important;
    }

    .fi-wi-qa-icon-badge {
        width: 2.5rem !important;
        height: 2.5rem !important;
        min-width: 2.5rem !important;
        min-height: 2.5rem !important;
        border-radius: 0.65rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: transform 0.2s ease !important;
    }

    .fi-wi-qa-card:hover .fi-wi-qa-icon-badge {
        transform: scale(1.06) !important;
    }

    .fi-wi-qa-card-texts {
        min-width: 0 !important;
    }

    .fi-wi-qa-card-title {
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        margin: 0 !important;
        line-height: 1.3 !important;
        transition: color 0.15s ease !important;
    }

    .fi-wi-qa-card-desc {
        font-size: 0.75rem !important;
        color: #64748B !important;
        margin-top: 0.15rem !important;
        margin-bottom: 0 !important;
        line-height: 1.3 !important;
    }

    .fi-wi-qa-arrow-btn {
        width: 1.85rem !important;
        height: 1.85rem !important;
        min-width: 1.85rem !important;
        min-height: 1.85rem !important;
        border-radius: 0.5rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: all 0.2s ease !important;
    }

    .fi-wi-qa-card:hover .fi-wi-qa-arrow-btn {
        transform: translateX(3px) !important;
    }

    /* Card Variant: Primary (Tambah Artikel) */
    .qa-variant-primary {
        background: linear-gradient(135deg, rgba(239, 246, 255, 0.85) 0%, rgba(219, 234, 254, 0.5) 100%) !important;
        border-color: rgba(191, 219, 254, 0.9) !important;
    }
    .qa-variant-primary:hover {
        background: linear-gradient(135deg, rgba(239, 246, 255, 1) 0%, rgba(219, 234, 254, 0.8) 100%) !important;
        border-color: #60A5FA !important;
    }
    .qa-variant-primary .fi-wi-qa-icon-badge {
        background: #2563EB !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35) !important;
    }
    .qa-variant-primary .fi-wi-qa-card-title { color: #1E3A8A !important; }
    .qa-variant-primary:hover .fi-wi-qa-card-title { color: #2563EB !important; }
    .qa-variant-primary .fi-wi-qa-arrow-btn {
        background: #ffffff !important;
        color: #60A5FA !important;
        border: 1px solid #BFDBFE !important;
    }
    .qa-variant-primary:hover .fi-wi-qa-arrow-btn {
        background: #2563EB !important;
        color: #ffffff !important;
        border-color: #2563EB !important;
    }

    /* Card Variant: Accent (Tambah Case Study) */
    .qa-variant-accent {
        background: linear-gradient(135deg, rgba(240, 249, 255, 0.85) 0%, rgba(224, 242, 254, 0.5) 100%) !important;
        border-color: rgba(186, 230, 253, 0.9) !important;
    }
    .qa-variant-accent:hover {
        background: linear-gradient(135deg, rgba(240, 249, 255, 1) 0%, rgba(224, 242, 254, 0.8) 100%) !important;
        border-color: #38BDF8 !important;
    }
    .qa-variant-accent .fi-wi-qa-icon-badge {
        background: #0284C7 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35) !important;
    }
    .qa-variant-accent .fi-wi-qa-card-title { color: #0C4A6E !important; }
    .qa-variant-accent:hover .fi-wi-qa-card-title { color: #0284C7 !important; }
    .qa-variant-accent .fi-wi-qa-arrow-btn {
        background: #ffffff !important;
        color: #38BDF8 !important;
        border: 1px solid #BAE6FD !important;
    }
    .qa-variant-accent:hover .fi-wi-qa-arrow-btn {
        background: #0284C7 !important;
        color: #ffffff !important;
        border-color: #0284C7 !important;
    }

    /* Card Variant: Neutral (Daftar Artikel & Case Studies) */
    .qa-variant-neutral {
        background: rgba(255, 255, 255, 0.75) !important;
        border-color: rgba(226, 232, 240, 0.9) !important;
    }
    .qa-variant-neutral:hover {
        background: #ffffff !important;
        border-color: #93C5FD !important;
    }
    .qa-variant-neutral .fi-wi-qa-icon-badge {
        background: #F1F5F9 !important;
        color: #475569 !important;
        border: 1px solid #E2E8F0 !important;
    }
    .qa-variant-neutral:hover .fi-wi-qa-icon-badge {
        background: #EFF6FF !important;
        color: #2563EB !important;
        border-color: #BFDBFE !important;
    }
    .qa-variant-neutral .fi-wi-qa-card-title { color: #1E293B !important; }
    .qa-variant-neutral:hover .fi-wi-qa-card-title { color: #2563EB !important; }
    .qa-variant-neutral .fi-wi-qa-arrow-btn {
        background: #F8FAFC !important;
        color: #94A3B8 !important;
        border: 1px solid #E2E8F0 !important;
    }
    .qa-variant-neutral:hover .fi-wi-qa-arrow-btn {
        background: #2563EB !important;
        color: #ffffff !important;
        border-color: #2563EB !important;
    }

    /* ==========================================================================
       DAY 22: AUTHENTICATION PAGES (LIGHT-BLUE GLASSMORPHISM)
       ========================================================================== */
    .fi-simple-layout {
        min-height: 100vh !important;
        padding: 1.5rem 1rem !important;
    }

    .fi-simple-main-ctn {
        width: 100% !important;
    }

    .fi-simple-main {
        background: rgba(255, 255, 255, 0.78) !important;
        backdrop-filter: blur(20px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
        border: 1px solid rgba(255, 255, 255, 0.92) !important;
        border-radius: 1.375rem !important;
        box-shadow: 0 20px 50px -12px rgba(29, 78, 216, 0.14), 0 4px 16px -4px rgba(29, 78, 216, 0.06) !important;
        padding: 2.25rem !important;
        animation: gizeraPageEnter 300ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    @media (max-width: 640px) {
        .fi-simple-main {
            padding: 1.5rem 1.25rem !important;
            border-radius: 1.125rem !important;
        }
    }

    .fi-simple-header {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        gap: 0.5rem !important;
        margin-bottom: 1.5rem !important;
    }

    .fi-simple-header .fi-logo {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: linear-gradient(135deg, #1D4ED8, #2563EB) !important;
        padding: 0.55rem 1.1rem !important;
        border-radius: 0.85rem !important;
        box-shadow: 0 6px 18px rgba(29, 78, 216, 0.22) !important;
        margin-bottom: 0.5rem !important;
    }

    .fi-simple-header .fi-logo img {
        filter: brightness(0) invert(1) !important;
        opacity: 1 !important;
    }

    .fi-simple-header-heading {
        font-size: 1.375rem !important;
        font-weight: 700 !important;
        color: #0F172A !important;
        letter-spacing: -0.02em !important;
    }

    .fi-simple-header-subheading {
        font-size: 0.875rem !important;
        color: #64748B !important;
        line-height: 1.5 !important;
    }

    /* ==========================================================================
       DAY 22: GLOBAL MOTION DESIGN SYSTEM & LOADING EXPERIENCE
       ========================================================================== */
    :root {
        --gizera-ease: cubic-bezier(0.16, 1, 0.3, 1);
        --gizera-duration-hover: 150ms;
        --gizera-duration-feedback: 200ms;
        --gizera-duration-overlay: 240ms;
        --gizera-duration-enter: 280ms;
    }

    @keyframes gizeraPageEnter {
        from {
            opacity: 0;
            transform: translateY(6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes gizeraOverlayEnter {
        from {
            opacity: 0;
            transform: translateY(4px) scale(0.985);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes gizeraShimmer {
        0% {
            background-position: -200% 0;
        }
        100% {
            background-position: 200% 0;
        }
    }

    .fi-page {
        animation: gizeraPageEnter var(--gizera-duration-enter) var(--gizera-ease) backwards;
    }

    .fi-modal-window,
    .fi-no-notification {
        animation: gizeraOverlayEnter var(--gizera-duration-overlay) var(--gizera-ease) backwards;
    }

    .fi-btn {
        transition: transform var(--gizera-duration-hover) var(--gizera-ease),
                    box-shadow var(--gizera-duration-feedback) var(--gizera-ease),
                    background-color var(--gizera-duration-hover) ease,
                    opacity var(--gizera-duration-hover) ease !important;
    }

    .fi-btn:active:not(:disabled) {
        transform: scale(0.985);
    }

    .fi-btn[disabled],
    .fi-btn[aria-busy="true"] {
        cursor: wait !important;
        opacity: 0.78 !important;
    }

    .fi-input-wrp {
        transition: border-color var(--gizera-duration-hover) ease,
                    box-shadow var(--gizera-duration-feedback) var(--gizera-ease) !important;
    }

    /* Navigation Progress Bar (Real Livewire SPA Navigation) */
    .gizera-nav-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 2.5px;
        width: 0;
        z-index: 9999;
        pointer-events: none;
        opacity: 0;
        background: linear-gradient(90deg, #2563EB, #38BDF8);
        box-shadow: 0 0 10px rgba(37, 99, 235, 0.45);
        transition: width 240ms var(--gizera-ease), opacity 180ms ease;
    }

    .gizera-nav-progress.is-active {
        opacity: 1;
        width: 72%;
    }

    .gizera-nav-progress.is-complete {
        opacity: 0;
        width: 100%;
    }

    /* Real Skeleton Shimmer for Loading States */
    .gizera-skeleton {
        background: linear-gradient(
            90deg,
            rgba(226, 232, 240, 0.55) 25%,
            rgba(241, 245, 249, 0.9) 50%,
            rgba(226, 232, 240, 0.55) 75%
        );
        background-size: 200% 100%;
        animation: gizeraShimmer 1.4s infinite linear;
        border-radius: 0.5rem;
    }

    /* Table Loading Feedback during Search / Filter / Sort / Pagination */
    .fi-ta-ctn {
        position: relative !important;
    }

    .fi-ta-ctn [wire\:loading].fi-ta-loading,
    .fi-ta-table[wire\:loading\.class] {
        transition: opacity var(--gizera-duration-hover) ease;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }

        .fi-page,
        .fi-simple-main,
        .fi-dropdown-panel,
        .fi-modal-window,
        .fi-no-notification {
            animation: none !important;
        }
    }
</style>
