<aside class="erp-sidebar" id="erp-sidebar" aria-label="Primary">
    <nav class="erp-sidebar__nav" aria-label="ERP modules">
        <a class="erp-sidebar__link {{ request()->is('dashboard') ? 'is-active' : '' }}" href="/dashboard">
            <i class="lni lnis-dashboard-square-1" aria-hidden="true"></i><span>Dashboard & KPIs</span>
        </a>

        <div class="erp-sidebar__accordion">
            <button type="button" class="erp-sidebar__accordion-trigger" id="erp-acc-vehicle-trigger"
                aria-expanded="false" aria-controls="erp-acc-vehicle-panel">
                <span class="erp-sidebar__accordion-label">
                    <i class="lni lnis-bus-1" aria-hidden="true"></i><span>Vehicle Management</span>
                </span>
                <i class="lni lnis-chevron-down erp-sidebar__accordion-chevron" aria-hidden="true"></i>
            </button>
            <div id="erp-acc-vehicle-panel" class="erp-sidebar__accordion-panel" role="region"
                aria-labelledby="erp-acc-vehicle-trigger" hidden>
                <a class="erp-sidebar__sublink" href="#">Fleet overview</a>
                <a class="erp-sidebar__sublink" href="#">Registrations &amp; documents</a>
                <a class="erp-sidebar__sublink" href="#">Insurance &amp; permits</a>
            </div>
        </div>

        <div class="erp-sidebar__accordion">
            <button type="button" class="erp-sidebar__accordion-trigger" id="erp-acc-vendor-trigger"
                aria-expanded="false" aria-controls="erp-acc-vendor-panel">
                <span class="erp-sidebar__accordion-label">
                    <i class="lni lnis-buildings-1" aria-hidden="true"></i><span>Vendor Management</span>
                </span>
                <i class="lni lnis-chevron-down erp-sidebar__accordion-chevron" aria-hidden="true"></i>
            </button>
            <div id="erp-acc-vendor-panel" class="erp-sidebar__accordion-panel" role="region"
                aria-labelledby="erp-acc-vendor-trigger" hidden>
                <a class="erp-sidebar__sublink" href="#">Vendor directory</a>
                <a class="erp-sidebar__sublink" href="#">Contracts &amp; rate cards</a>
                <a class="erp-sidebar__sublink" href="#">Onboarding</a>
            </div>
        </div>

        <div class="erp-sidebar__accordion">
            <button type="button" class="erp-sidebar__accordion-trigger" id="erp-acc-driver-trigger"
                aria-expanded="false" aria-controls="erp-acc-driver-panel">
                <span class="erp-sidebar__accordion-label">
                    <i class="lni lnis-user-4" aria-hidden="true"></i><span>Driver Management</span>
                </span>
                <i class="lni lnis-chevron-down erp-sidebar__accordion-chevron" aria-hidden="true"></i>
            </button>
            <div id="erp-acc-driver-panel" class="erp-sidebar__accordion-panel" role="region"
                aria-labelledby="erp-acc-driver-trigger" hidden>
                <a class="erp-sidebar__sublink" href="#">Driver directory</a>
                <a class="erp-sidebar__sublink" href="#">Licenses &amp; compliance</a>
                <a class="erp-sidebar__sublink" href="#">Shifts &amp; availability</a>
            </div>
        </div>

        <a class="erp-sidebar__link" href="#"><i class="lni lnis-truck-delivery-1" aria-hidden="true"></i><span>Trip
                Management</span></a>

        <a class="erp-sidebar__link" href="#"><i class="lni lnis-user-multiple-4" aria-hidden="true"></i><span>Customer
                Management</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-ticket-1"
                aria-hidden="true"></i><span>Coupons</span></a>

        <a class="erp-sidebar__link" href="#"><i class="lni lnis-map-marker-1" aria-hidden="true"></i><span>Live
                Tracking</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-route-1" aria-hidden="true"></i><span>Route
                Planner</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-map-pin-5"
                aria-hidden="true"></i><span>Geofence</span></a>

        <p class="erp-sidebar__section">Warehouse and Maintenance</p>
        <a class="erp-sidebar__link {{ request()->is('inventory') ? 'is-active' : '' }}" href="/inventory">
            <i class="lni lnis-box-archive-1" aria-hidden="true"></i><span>Parts Stock</span>
        </a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-clipboard" aria-hidden="true"></i><span>Maintenance Job
                Cards</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-car-6" aria-hidden="true"></i><span>Tyre
                Lifecycle</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-calculator-1" aria-hidden="true"></i><span>Attendance
                &amp; Payroll</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-chat-bubble-2" aria-hidden="true"></i><span>Driver
                Chat</span></a>

        <a class="erp-sidebar__link" href="#"><i class="lni lnis-bolt-3" aria-hidden="true"></i><span>Fuel
                Management</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-stopwatch" aria-hidden="true"></i><span>Service
                Reminders</span></a>

        <a class="erp-sidebar__link" href="#"><i class="lni lnis-shield-2" aria-hidden="true"></i><span>Incident
                Management</span></a>

        <p class="erp-sidebar__section">Settings and Support</p>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-alarm-1" aria-hidden="true"></i><span>Alerts &amp;
                Notifications</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-wallet-1" aria-hidden="true"></i><span>Accounts &amp;
                Settlements</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-bar-chart-4"
                aria-hidden="true"></i><span>Reports</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-locked-1" aria-hidden="true"></i><span>Roles &amp;
                Permissions</span></a>
        <a class="erp-sidebar__link" href="#"><i class="lni lnis-gear-1" aria-hidden="true"></i><span>Settings &amp;
                Integrations</span></a>

    </nav>
</aside>