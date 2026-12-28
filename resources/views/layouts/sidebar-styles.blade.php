<style>
    /* =========================================================================
       SIDEBAR & SHELL LAYOUT STYLES (IDDS Clean Standard: 244px, 14px, 42px)
       ========================================================================= */
    .role-sidebar-shell {
        display: grid;
        grid-template-columns: 264px minmax(0, 1fr);
        grid-template-rows: 60px minmax(0, 1fr);
        min-width: 0;
        min-height: 100vh;
    }
    .role-sidebar-shell.is-sidebar-collapsed {
        grid-template-columns: 76px minmax(0, 1fr);
    }
    .role-sidebar-shell > .role-header { grid-column: 2; grid-row: 1; }
    .role-sidebar-shell > .role-sidebar { grid-column: 1; grid-row: 1 / span 2; }
    .role-sidebar-shell > .dashboard-main,
    .role-sidebar-shell > .main-content,
    .role-sidebar-shell > .role-admin-main { grid-column: 2; grid-row: 2; min-width: 0; }

    .role-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow: hidden;
        z-index: 60;
        display: flex;
        min-width: 0;
        flex-direction: column;
        padding: 0 12px 16px;
        border-right: 1px solid #EAECF0;
        background: #FFFFFF;
    }
    .role-sidebar-brand-row {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        height: 60px;
        flex-shrink: 0;
        padding: 0 4px;
        border-bottom: 1px solid #EAECF0;
    }
    .role-sidebar-brand {
        display: inline-flex;
        min-width: 0;
        align-items: center;
        text-decoration: none;
    }
    .role-sidebar-brand img {
        display: block;
        width: 144px;
        max-width: 100%;
        max-height: 34px;
        object-fit: contain;
        object-position: left center;
    }
    .role-sidebar-brand img.role-sidebar-brand-icon { display: none; }
    .role-sidebar-toggle {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #667085;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, border-color 140ms ease;
    }
    .role-sidebar-toggle:hover { color: #00629B; background: #EBF5FB; border-color: #BAE3F5; }

    .role-sidebar-section {
        margin: 12px 0 4px 10px;
        color: #667085;
        font-size: 0.6875rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .role-sidebar-nav { display: grid; gap: 2px; }
    .role-sidebar-link {
        display: flex;
        min-width: 0;
        min-height: 38px;
        align-items: center;
        gap: 10px;
        padding: 0 12px;
        border-left: 3px solid transparent;
        border-radius: 8px;
        color: #344054;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 140ms ease, color 140ms ease, border-color 140ms ease;
    }
    .role-sidebar-link > i {
        display: grid;
        flex: 0 0 18px;
        place-items: center;
        color: #667085;
        font-size: 0.9rem;
    }
    .role-sidebar-link:hover:not(.active):not(.disabled) {
        background: #F2F4F7;
        color: #101828;
    }
    .role-sidebar-link:hover:not(.active):not(.disabled) > i {
        color: #00629B;
    }
    /* IDDS Active Menu Style: Soft Water Tint + Civic Blue + 3px Left Indicator */
    .role-sidebar-link.active {
        background: #EBF5FB;
        color: #00629B;
        font-weight: 600;
        border-left-color: #00629B;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }
    .role-sidebar-link.active > i { color: #00629B; }
    .role-sidebar-link.disabled { color: #98A2B3; cursor: not-allowed; }
    .role-sidebar-link.disabled > i { color: #98A2B3; }
    .role-sidebar-link-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .role-sidebar-badge {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #FEF3F2;
        border: 1px solid #FECDCA;
        color: #B42318;
        font-size: 0.6875rem;
        font-weight: 700;
    }
    .role-sidebar-divider {
        height: 1px;
        margin: 10px 4px 2px;
        border: 0;
        background: #EAECF0;
    }

    /* Collapsed Desktop State */
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-section,
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-link-label,
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-badge { display: none; }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-brand-row { justify-content: center; gap: 4px; padding: 0; }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-brand img.role-sidebar-brand-full { display: none; }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-brand img.role-sidebar-brand-icon {
        display: block;
        width: 24px;
        height: 24px;
    }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-toggle { width: 24px; height: 24px; flex: 0 0 24px; }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-link { justify-content: center; padding: 0; border-left: 0; border-radius: 8px; }
    .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-divider { width: 28px; margin: 10px auto; }

    /* =========================================================================
       TOPBAR HEADER STYLES
       ========================================================================= */
    .role-header {
        position: sticky;
        top: 0;
        z-index: 50;
        display: flex;
        min-width: 0;
        min-height: 60px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 24px;
        border-bottom: 1px solid #EAECF0;
        background: #FFFFFF;
    }
    .role-header-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        font-size: 0.8125rem;
        color: #667085;
    }
    .role-header-breadcrumb strong {
        color: #101828;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .role-header-actions { display: flex; align-items: center; gap: 14px; margin-left: auto; shrink: 0; }
    .role-header-notifications { position: relative; display: grid; width: 38px; height: 38px; place-items: center; border: 0; border-radius: 8px; background: transparent; color: #475467; font-size: 1rem; }
    .role-header-notifications:hover { background: #F2F4F7; color: #00629B; }
    .role-header-notification-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; border: 1.5px solid #FFFFFF; border-radius: 50%; background: #B42318; }
    .role-header-account { position: relative; }
    .role-header-account-toggle { display: flex; align-items: center; gap: 10px; min-height: 42px; padding: 2px 6px; border: 0; border-radius: 10px; background: transparent; color: #101828; text-align: left; }
    .role-header-account-toggle:hover { background: #F8FAFC; color: #00629B; }
    .role-header-avatar { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border-radius: 50%; border: 1px solid #BAE3F5; background: #EBF5FB; color: #00629B; font-size: 0.75rem; font-weight: 700; }
    .role-header-account-copy { display: grid; gap: 1px; }
    .role-header-account-copy strong { max-width: 150px; overflow: hidden; font-size: 0.8125rem; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; color: #101828; }
    .role-header-account-copy small { color: #667085; font-size: 0.75rem; }
    .role-header-chevron { margin-left: 2px; color: #667085; font-size: 0.7rem; }
    .role-header-dropdown { position: absolute; top: calc(100% + 10px); right: 0; z-index: 100; width: 220px; padding: 6px; border: 1px solid #EAECF0; border-radius: 12px; background: #FFFFFF; box-shadow: 0 12px 24px rgb(16 24 40 / 12%); }
    .role-header-dropdown[hidden] { display: none; }
    .role-header-dropdown-item { display: flex; width: 100%; min-height: 40px; align-items: center; gap: 10px; padding: 0 10px; border: 0; border-radius: 8px; background: transparent; color: #344054; font: inherit; font-size: 0.8125rem; font-weight: 500; text-align: left; text-decoration: none; }
    .role-header-dropdown-item:hover { background: #F2F4F7; color: #101828; }
    .role-header-dropdown-item i { width: 16px; color: #667085; text-align: center; }
    .role-header-dropdown-item[aria-disabled="true"] { color: #98A2B3; cursor: default; }
    .role-header-dropdown-divider { height: 1px; margin: 5px 4px; border: 0; background: #EAECF0; }
    .role-header-dropdown form { margin: 0; }
    .role-header-logout { color: #B42318; cursor: pointer; }
    .role-header-logout:hover { background: #FEF3F2; color: #B42318; }
    .role-header-logout i { color: #B42318; }

    /* =========================================================================
       RESPONSIVE (MOBILE <= 768px)
       ========================================================================= */
    @media (max-width: 768px) {
        .role-sidebar-shell,
        .role-sidebar-shell.is-sidebar-collapsed {
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto;
        }
        .role-sidebar-shell > .role-header,
        .role-sidebar-shell > .role-sidebar,
        .role-sidebar-shell > .dashboard-main,
        .role-sidebar-shell > .main-content,
        .role-sidebar-shell > .role-admin-main { grid-column: 1; grid-row: auto; }

        .role-sidebar { position: static; height: auto; overflow: visible; padding: 8px 14px 12px; border-right: 0; border-bottom: 1px solid #EAECF0; }
        .role-sidebar.is-penyalur-role { padding-bottom: 8px; }
        .role-sidebar.is-penyalur-role > nav { display: none; }
        .role-sidebar-brand-row { height: 48px; border-bottom: 0; }
        .role-sidebar-brand img { width: 128px; max-height: 32px; }
        .role-sidebar-toggle { display: none; }
        .role-sidebar-nav { display: flex; gap: 6px; overflow-x: auto; padding: 6px 0 2px; }
        .role-sidebar-link { flex: 0 0 auto; min-height: 42px; padding: 0 12px; white-space: nowrap; border-left: 0; border-radius: 8px; }
        .role-sidebar-link.active { border: 1px solid #BAE3F5; border-radius: 8px; }
        .role-sidebar-section,
        .role-sidebar-divider { display: none; }

        .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-link-label { display: initial; }
        .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-brand img.role-sidebar-brand-full { display: block; }
        .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-brand img.role-sidebar-brand-icon { display: none; }
        .role-sidebar-shell.is-sidebar-collapsed .role-sidebar-link { justify-content: flex-start; padding: 0 12px; }

        .role-header { min-height: 56px; gap: 10px; padding: 8px 14px; }
        .role-header-breadcrumb { font-size: 0.75rem; }
        .role-header-actions { gap: 8px; }
        .role-header-account-copy { display: none; }
    }
</style>
