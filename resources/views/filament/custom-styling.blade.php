<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --gizera-primary: #0752ff;
        --gizera-primary-hover: #003ee6;
        --gizera-navy: #00121c;
        --gizera-bg-light: #f5f7f7;
        font-family: 'Golos Text', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }

    /* Smooth typography across panel */
    body, .fi-body {
        font-family: 'Golos Text', 'Inter', sans-serif !important;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Card styling consistent with Gizera Web (12px - 14px border radius, subtle border) */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-widget > div {
        border-radius: 0.875rem !important;
        border: 1px solid rgba(0, 0, 0, 0.06) !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 1px 2px -1px rgba(0, 0, 0, 0.03) !important;
    }

    .dark .fi-section,
    .dark .fi-ta-ctn,
    .dark .fi-wi-widget > div {
        border-color: rgba(255, 255, 255, 0.08) !important;
        background-color: #0b111e !important;
    }

    /* Buttons styling */
    .fi-btn {
        border-radius: 0.625rem !important;
        font-weight: 500 !important;
        transition: all 0.15s ease-in-out;
    }

    /* Input & Select Wrappers */
    .fi-input-wrp {
        border-radius: 0.625rem !important;
        border-color: rgba(0, 0, 0, 0.1) !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dark .fi-input-wrp {
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    /* Prevent vertical text clipping in Select and Choices dropdowns */
    .fi-fo-select-wrp .fi-input-wrp,
    .fi-select-input {
        min-height: 2.75rem !important;
    }

    .fi-select-input .choices__inner {
        min-height: 2.75rem !important;
        padding-top: 0.35rem !important;
        padding-bottom: 0.35rem !important;
        padding-left: 0.75rem !important;
        padding-right: 2rem !important;
        display: flex !important;
        align-items: center !important;
        border: none !important;
        background: transparent !important;
    }

    .fi-select-input .choices__list--single {
        padding: 0 !important;
        line-height: 1.5 !important;
        display: flex !important;
        align-items: center !important;
    }

    .fi-select-input .choices__list--single .choices__item {
        line-height: 1.5 !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: visible !important;
    }

    .fi-select-input .choices__list--dropdown {
        border-radius: 0.625rem !important;
        margin-top: 0.25rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
    }

    .fi-select-input .choices__list--dropdown .choices__item {
        padding: 0.5rem 0.875rem !important;
        line-height: 1.5 !important;
    }

    /* Pill Badges */
    .fi-badge {
        border-radius: 9999px !important;
        padding-left: 0.625rem !important;
        padding-right: 0.625rem !important;
        font-weight: 500 !important;
        letter-spacing: 0.01em;
    }

    /* Navigation item active state */
    .fi-sidebar-nav-item > a {
        border-radius: 0.625rem !important;
    }

    /* Topbar border accent */
    .fi-topbar {
        border-bottom: 1px solid rgba(0, 0, 0, 0.06) !important;
    }

    .dark .fi-topbar {
        border-bottom: 1px solid rgba(255, 255, 255, 0.07) !important;
        background-color: #070d17 !important;
    }

    /* Sidebar background matching Gizera brand depth */
    .dark .fi-sidebar {
        background-color: #060b14 !important;
        border-right-color: rgba(255, 255, 255, 0.06) !important;
    }
</style>
