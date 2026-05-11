<header class="app-header" role="banner">
    <div class="app-header__grid">
        <div class="app-header__brand-slot">
            <div class="app-header__brand">
                <span class="app-header__logo">TT</span>
                <div class="app-header__titles">
                    <p class="app-header__title">TikTruck ERP</p>
                    <p class="app-header__subtitle">Admin Panel</p>
                </div>
            </div>
        </div>
        <div class="app-header__toolbar">
            <x-buttons.iconbutton id="erp-sidebar-toggle" variant="outline" size="md" shape="rounded" iconOnly="true"
                ariaLabel="Close navigation menu" title="Menu" iconFamily="lni" icon="lnis-menu-hamburger-1"
                aria-expanded="true" aria-controls="erp-sidebar" />
            <span class="app-header__toolbar-spacer" aria-hidden="true"></span>
            <div class="app-header__right">
                <x-buttons.iconbutton variant="outline" size="md" shape="rounded" iconOnly="true"
                    ariaLabel="Open notifications" title="Notifications" iconFamily="lni" icon="lnis-bell-1" />

                <x-buttons.iconbutton variant="outline" size="md" shape="rounded" iconOnly="true"
                    ariaLabel="Switch dark or light mode" title="Theme mode" iconFamily="lni"
                    icon="lnis-moon-half-right-5" />

                <x-buttons.iconbutton variant="outline" size="md" shape="pill" iconOnly="true"
                    ariaLabel="Open profile menu" title="Profile"
                    iconImage="https://ui-avatars.com/api/?name=Sumit+Ranjan&background=1e293b&color=ffffff&size=128&bold=true"
                    iconAlt="User avatar" />
            </div>
        </div>
    </div>
</header>