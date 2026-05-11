@extends('main')

@section('content')
    @php
        $kpis = [
            ['title' => 'Total Vehicles', 'value' => '268', 'hint' => 'Across all branches'],
            ['title' => 'Total Drivers', 'value' => '241', 'hint' => 'Verified and active'],
            ['title' => 'Total Customers', 'value' => '1,482', 'hint' => 'Business + individual'],
            ['title' => 'Today Trips', 'value' => '93', 'hint' => '42 in-progress'],
            // ['title' => 'Active Trips', 'value' => '42', 'hint' => 'Live on road now'],
            // ['title' => 'Delayed Trips', 'value' => '7', 'hint' => 'ETA breach risk'],
        ];

        $fleetStats = [
            ['label' => 'Moving', 'value' => '96'],
            ['label' => 'Parked', 'value' => '112'],
            ['label' => 'Offline', 'value' => '38'],
            ['label' => 'No data', 'value' => '22'],
            ['label' => 'In trip', 'value' => '121'],
            ['label' => 'Available', 'value' => '86'],
            ['label' => 'Inactive', 'value' => '19'],
        ];

        $fuelSeries = [
            ['label' => 'Sat', 'value' => 48],
            ['label' => 'Sun', 'value' => 52],
            ['label' => 'Mon', 'value' => 64],
            ['label' => 'Tue', 'value' => 59],
            ['label' => 'Wed', 'value' => 71],
            ['label' => 'Thu', 'value' => 68],
            ['label' => 'Fri', 'value' => 62],
        ];

        $incomeExpenseSeries = [
            ['label' => 'Sat', 'value' => 42],
            ['label' => 'Sun', 'value' => 56],
            ['label' => 'Mon', 'value' => 74],
            ['label' => 'Tue', 'value' => 66],
            ['label' => 'Wed', 'value' => 81],
            ['label' => 'Thu', 'value' => 72],
            ['label' => 'Fri', 'value' => 69],
        ];

        $tripRows = [
            ['TRP-23041', 'Muscat -> Dubai', 'In Transit', 'On-time', 'Driver: Tariq'],
            ['TRP-23042', 'Dubai -> Riyadh', 'At Border', 'Risk', 'Driver: Salim'],
            ['TRP-23043', 'Sohar -> Abu Dhabi', 'Picked Up', 'On-time', 'Driver: Vikas'],
            ['TRP-23044', 'Doha -> Dammam', 'Delayed', 'Delayed', 'Driver: Nabil'],
        ];

        $activityRows = [
            ['2 min ago', 'Trip TRP-23041 entered Dubai city geofence'],
            ['9 min ago', 'POD uploaded for TRP-23018'],
            ['15 min ago', 'Fuel expense submitted by Driver Salim'],
            ['26 min ago', 'Customs hold marked on TRP-23042'],
            ['32 min ago', 'Reminder: 3 vehicles due for service in 7 days'],
        ];
    @endphp

    <div class="erp-dashboard">
        <x-layout.breadcrumb :items="[
            ['label' => 'Home', 'url' => '/dashboard'],
            ['label' => 'ERP Admin Dashboard'],
        ]" />

        <div class="erp-dashboard__header">
            <div>
                <h1>Control Tower Dashboard</h1>
                <p>One screen for fleet, trips, cost, risk, and service health across countries and branches.</p>
            </div>
            <div class="erp-dashboard__actions" role="toolbar" aria-label="Dashboard actions">
                <x-buttons.iconbutton variant="outline" size="md" shape="rounded" iconOnly="true"
                    ariaLabel="Refresh overview" title="Refresh overview" iconFamily="lni" icon="lni-reload-1" />
                <x-buttons.iconbutton variant="outline" size="md" shape="rounded" iconOnly="true"
                    ariaLabel="Export snapshot" title="Export snapshot" iconFamily="lni" icon="lni-download-1" />
                <x-buttons.iconbutton id="erpFilterToggle" variant="outline" size="md" shape="rounded" iconOnly="true"
                    ariaLabel="Open filters panel" title="Filters" iconFamily="lni" icon="lni-funnel-1"
                    aria-controls="erpFilterDrawer" aria-expanded="false" />
            </div>
        </div>

        <div class="erp-dashboard__kpi-strip">
            @foreach ($kpis as $kpi)
                <x-feedback.card :title="$kpi['title']">
                    <p class="tt-ui-number erp-dashboard__kpi-value">{{ $kpi['value'] }}</p>
                    <small>{{ $kpi['hint'] }}</small>
                </x-feedback.card>
            @endforeach
        </div>

        <div class="erp-dashboard__grid-3">
            <x-feedback.card title="Fleet Statistics and Utilization">
                <div class="erp-dashboard__stats-grid">
                    @foreach ($fleetStats as $stat)
                        <div class="erp-dashboard__stat-chip">
                            <span>{{ $stat['label'] }}</span>
                            <strong class="tt-ui-number">{{ $stat['value'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </x-feedback.card>

            <x-feedback.card title="Needs Attention">
                <ul class="erp-dashboard__attention-list">
                    <li>7 delayed trips require dispatcher action.</li>
                    <li>5 vehicles are in GPS offline/no-data state.</li>
                    <li>3 service reminders are due in 24 hours.</li>
                    <li>2 vendor settlements are overdue.</li>
                    <li>1 customs hold waiting compliance document.</li>
                </ul>
            </x-feedback.card>

            <x-layout.chart title="Fuel Consumption (Last 7 Days)" :series="$fuelSeries" />
        </div>

        <div class="erp-dashboard__grid-2">
            <x-layout.chart title="Income vs Expense Trend" :series="$incomeExpenseSeries" />
            <x-feedback.card title="Today Snapshot">
                <div class="erp-dashboard__sync-grid">
                    <div>
                        <span>Available Vehicles</span>
                        <strong class="tt-ui-number">86</strong>
                    </div>
                    <div>
                        <span>Revenue (Today)</span>
                        <strong class="tt-ui-number">AED 412k</strong>
                    </div>
                    <div>
                        <span>Expense (Today)</span>
                        <strong class="tt-ui-number">AED 287k</strong>
                    </div>
                    <div>
                        <span>Net Position</span>
                        <strong class="tt-ui-number">AED 125k</strong>
                    </div>
                </div>
            </x-feedback.card>
        </div>

        <x-feedback.card title="Operational Tables">
            <p class="erp-dashboard__section-note">Trip execution and event feed for dispatch actions.</p>
            <div class="erp-dashboard__grid-2">
                <x-layout.datatable :columns="['Trip', 'Route', 'Status', 'Health', 'Assignment']" :rows="$tripRows" />
                <x-layout.datatable :columns="['Time', 'Event']" :rows="$activityRows" />
            </div>
        </x-feedback.card>

        <x-feedback.card title="Health and Sync">
            <p class="erp-dashboard__section-note">System reliability and maintenance readiness.</p>
            <div class="erp-dashboard__grid-2">
                <div class="erp-dashboard__sync-grid">
                    <div>
                        <span>Traccar Gateway</span>
                        <strong class="tt-ui-number">Healthy</strong>
                    </div>
                    <div>
                        <span>Last Sync</span>
                        <strong class="tt-ui-number">14 sec ago</strong>
                    </div>
                    <div>
                        <span>No-data Devices</span>
                        <strong class="tt-ui-number">22</strong>
                    </div>
                    <div>
                        <span>Offline Devices</span>
                        <strong class="tt-ui-number">38</strong>
                    </div>
                </div>
                <div class="erp-dashboard__sync-grid">
                    <div>
                        <span>Overdue Service</span>
                        <strong class="tt-ui-number">9</strong>
                    </div>
                    <div>
                        <span>Due Soon (7 days)</span>
                        <strong class="tt-ui-number">14</strong>
                    </div>
                    <div>
                        <span>Running Status</span>
                        <strong class="tt-ui-number">Normal</strong>
                    </div>
                    <div>
                        <span>Geofence Breaches</span>
                        <strong class="tt-ui-number">3</strong>
                    </div>
                </div>
            </div>
        </x-feedback.card>

        <x-feedback.card title="Performance Insights">
            <p class="erp-dashboard__section-note">Top performers and major cost drivers.</p>
            <div class="erp-dashboard__grid-2">
                <x-layout.datatable :columns="['Category', 'Top 1', 'Top 2']" :rows="[
            ['Vehicles', 'VHC-021', 'VHC-008'],
            ['Routes', 'Muscat -> Dubai', 'Dubai -> Riyadh'],
            ['Customers', 'Al Noor Trading', 'Rafid Retail'],
        ]" />
                <x-layout.datatable :columns="['Bucket', 'Value']" :rows="[
            ['Fuel', 'AED 91,200'],
            ['Vendor payouts', 'AED 73,800'],
            ['Maintenance', 'AED 24,100'],
            ['Monthly total cost (MTD)', 'AED 1,821,000'],
        ]" />
            </div>
        </x-feedback.card>
    </div>

    <aside id="erpFilterDrawer" class="erp-filter-drawer" aria-label="Filter panel" aria-hidden="true">
        <header class="erp-filter-drawer__header">
            <h3>Filters</h3>
            <x-buttons.iconbutton id="erpFilterClose" variant="ghost" size="sm" shape="rounded" iconOnly="true"
                ariaLabel="Close filters panel" title="Close" iconFamily="lni" icon="lni-close" />
        </header>

        <div class="erp-filter-drawer__body">
            <div class="erp-filter-drawer__summary">
                <div>
                    <p class="erp-filter-drawer__summary-title">Active Filters</p>
                    <div id="erpActiveFilters" class="erp-filter-drawer__chips"></div>
                </div>
                <button id="erpResetAllFilters" type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm">Reset
                    all</button>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="date_range">
                <x-forms.field label="Date range" for="date_range">
                    <x-forms.select id="date_range" name="date_range" :options="[
            'today' => 'Today',
            'last_7' => 'Last 7 days',
            'month' => 'This month',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="country">
                <x-forms.field label="Country" for="country">
                    <x-forms.select id="country" name="country" :options="[
            'all' => 'All countries',
            'oman' => 'Oman',
            'uae' => 'UAE',
            'saudi' => 'Saudi Arabia',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="branch">
                <x-forms.field label="Branch" for="branch">
                    <x-forms.select id="branch" name="branch" :options="[
            'all' => 'All branches',
            'muscat' => 'Muscat HQ',
            'dubai' => 'Dubai Ops',
            'riyadh' => 'Riyadh Ops',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="vendor">
                <x-forms.field label="Vendor" for="vendor">
                    <x-forms.select id="vendor" name="vendor" :options="[
            'all' => 'All vendors',
            'owned' => 'Owned fleet',
            'vnd_1' => 'Vendor A',
            'vnd_2' => 'Vendor B',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="vehicle_group">
                <x-forms.field label="Vehicle group" for="vehicle_group">
                    <x-forms.select id="vehicle_group" name="vehicle_group" :options="[
            'all' => 'All groups',
            'reefer' => 'Reefer',
            'box' => 'Box truck',
            'flatbed' => 'Flatbed',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>

            <div class="erp-filter-drawer__row" data-filter-key="base_currency">
                <x-forms.field label="Base currency" for="base_currency">
                    <x-forms.select id="base_currency" name="base_currency" :options="[
            'aed' => 'AED',
            'sar' => 'SAR',
            'omr' => 'OMR',
        ]" />
                </x-forms.field>
                <div class="erp-filter-drawer__actions">
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm" data-filter-apply>Apply
                        filter</button>
                    <button type="button" class="tt-ui-btn tt-ui-btn--outline tt-ui-btn--sm"
                        data-filter-clear>Reset</button>
                    <span class="erp-filter-drawer__state" data-filter-state>No filter selected</span>
                </div>
            </div>
        </div>
    </aside>

    <script>
        (() => {
            const toggle = document.getElementById('erpFilterToggle');
            const close = document.getElementById('erpFilterClose');
            const drawer = document.getElementById('erpFilterDrawer');
            const activeFiltersEl = document.getElementById('erpActiveFilters');
            const resetAllBtn = document.getElementById('erpResetAllFilters');
            if (!toggle || !close || !drawer || !activeFiltersEl || !resetAllBtn) return;

            const rows = Array.from(drawer.querySelectorAll('.erp-filter-drawer__row[data-filter-key]'));
            const state = {};

            const openDrawer = () => {
                drawer.classList.add('is-open');
                drawer.setAttribute('aria-hidden', 'false');
                toggle.setAttribute('aria-expanded', 'true');
            };

            const closeDrawer = () => {
                drawer.classList.remove('is-open');
                drawer.setAttribute('aria-hidden', 'true');
                toggle.setAttribute('aria-expanded', 'false');
            };

            const renderSummary = () => {
                const entries = Object.entries(state);
                activeFiltersEl.innerHTML = '';
                if (!entries.length) {
                    const chip = document.createElement('span');
                    chip.className = 'erp-filter-drawer__chip is-empty';
                    chip.textContent = 'No active filters';
                    activeFiltersEl.appendChild(chip);
                    return;
                }
                entries.forEach(([key, value]) => {
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'erp-filter-drawer__chip';
                    chip.dataset.filterChip = key;
                    chip.textContent = `${key.replace('_', ' ')}: ${value}`;
                    chip.title = 'Remove this filter';
                    chip.addEventListener('click', () => clearFilter(key));
                    activeFiltersEl.appendChild(chip);
                });
            };

            const syncUrl = () => {
                const url = new URL(window.location.href);
                ['date_range', 'country', 'branch', 'vendor', 'vehicle_group', 'base_currency'].forEach((key) => {
                    url.searchParams.delete(key);
                });
                Object.entries(state).forEach(([key, value]) => {
                    url.searchParams.set(key, value);
                });
                window.history.replaceState({}, '', url.toString());
            };

            const setRowState = (row, text, applied = false) => {
                const status = row.querySelector('[data-filter-state]');
                if (!status) return;
                status.textContent = text;
                status.classList.toggle('is-applied', applied);
            };

            const clearFilter = (key) => {
                const row = rows.find((r) => r.dataset.filterKey === key);
                if (!row) return;
                const select = row.querySelector('select');
                if (select) {
                    select.selectedIndex = 0;
                }
                delete state[key];
                setRowState(row, 'No filter selected', false);
                syncUrl();
                renderSummary();
            };

            rows.forEach((row) => {
                const key = row.dataset.filterKey;
                const select = row.querySelector('select');
                const applyBtn = row.querySelector('[data-filter-apply]');
                const clearBtn = row.querySelector('[data-filter-clear]');
                if (!key || !select || !applyBtn || !clearBtn) return;

                const queryValue = new URLSearchParams(window.location.search).get(key);
                if (queryValue) {
                    const exists = Array.from(select.options).some((opt) => opt.value === queryValue);
                    if (exists) {
                        select.value = queryValue;
                        state[key] = queryValue;
                        setRowState(row, `Selected: ${select.options[select.selectedIndex].text}`, true);
                    }
                }

                applyBtn.addEventListener('click', () => {
                    const value = select.value;
                    const label = select.options[select.selectedIndex]?.text ?? value;
                    if (!value || value === 'all') {
                        delete state[key];
                        setRowState(row, 'No filter selected', false);
                    } else {
                        state[key] = value;
                        setRowState(row, `Selected: ${label}`, true);
                    }
                    syncUrl();
                    renderSummary();
                });

                clearBtn.addEventListener('click', () => clearFilter(key));
            });

            resetAllBtn.addEventListener('click', () => {
                rows.forEach((row) => clearFilter(row.dataset.filterKey));
            });

            renderSummary();

            toggle.addEventListener('click', openDrawer);
            close.addEventListener('click', closeDrawer);
            document.addEventListener('click', (event) => {
                const isOpen = drawer.classList.contains('is-open');
                if (!isOpen) return;

                const clickedInsideDrawer = drawer.contains(event.target);
                const clickedToggle = toggle.contains(event.target);
                if (!clickedInsideDrawer && !clickedToggle) {
                    closeDrawer();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeDrawer();
            });
        })();
    </script>
@endsection