@extends('main')

@section('content')
    <div class="tt-ui-sample-page">
        <header class="tt-ui-sample-header">
            <h1>Sample UI Components</h1>
            <p>Review all reusable components visually and suggest changes.</p>
        </header>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Actions">
                <x-actions.button-group>
                    <x-actions.button>Primary Button</x-actions.button>
                    <x-actions.button variant="outline">Outline Button</x-actions.button>
                    <x-actions.button size="sm">Small Button</x-actions.button>
                    <x-actions.button href="/inventory">Link Button</x-actions.button>
                    <x-buttons.iconbutton iconFamily="lni" icon="lni-plus" label="Icon Button" />
                </x-actions.button-group>
                <div style="height: 0.75rem;"></div>
                <x-actions.dropdown-trigger label="Quick actions">
                    <a href="/dashboard">Go to Dashboard</a><br>
                    <a href="/inventory">Open Inventory</a>
                </x-actions.dropdown-trigger>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Forms">
                <x-forms.field label="Route Name" for="sample_route" hint="Pickup City to Drop City">
                    <x-forms.input id="sample_route" name="sample_route" placeholder="Delhi to Jaipur"
                        aria-describedby="sample_route-hint" />
                </x-forms.field>

                <x-forms.field label="Numeric Input Variant" for="sample_weight">
                    <x-forms.input id="sample_weight" name="sample_weight" type="number" value="1200"
                        placeholder="Enter weight" prefix-icon="lni lni-calculator" suffix-icon="lni lni-package" />
                </x-forms.field>

                <x-forms.field label="Floating Input Variant" for="sample_company">
                    <x-forms.floating-input id="sample_company" name="sample_company" label="Company Name"
                        value="Dash and Dots" />
                </x-forms.field>

                <x-forms.field label="Vehicle Type" for="sample_vehicle">
                    <x-forms.select id="sample_vehicle" name="sample_vehicle" :options="[
                        'mini' => 'Mini Truck',
                        'medium' => 'Medium Truck',
                        'large' => 'Large Truck',
                    ]" />
                </x-forms.field>

                <x-forms.field label="Special Notes" for="sample_notes" hint="Shown to drivers at pickup.">
                    <x-forms.textarea id="sample_notes" name="sample_notes" rows="3" max-length="180"
                        placeholder="Handling or pickup notes..." aria-describedby="sample_notes-hint" />
                </x-forms.field>

                <x-forms.field label="Searchable Select (datalist pattern)">
                    <x-forms.search-select name="sample_searchable_city" :options="['Delhi', 'Jaipur', 'Ahmedabad', 'Surat', 'Pune', 'Bengaluru']" />
                </x-forms.field>

                <x-forms.field label="Smart Select (Multi + Chips + Search)">
                    <x-forms.smart-select name="sample_smart_multi" :options="[
                        'fragile' => 'Fragile',
                        'high_value' => 'High Value',
                        'cold_chain' => 'Cold Chain',
                        'express' => 'Express',
                        'insurance' => 'Insurance',
                        'priority' => 'Priority',
                        'oversize' => 'Oversize',
                    ]" :selected="['fragile', 'insurance', 'priority']" :multiple="true"
                        placeholder="Search and select tags" />
                </x-forms.field>

                <x-forms.field label="Chip Select Pattern">
                    <x-forms.chip-select name="sample_chip_vehicle" group-label="Vehicle size options" :options="[
                        'small' => 'Small',
                        'medium' => 'Medium',
                        'large' => 'Large',
                        'xl' => 'XL',
                    ]" :selected="['medium', 'large']" />
                </x-forms.field>

                <x-forms.field label="Smart Select (Single)">
                    <x-forms.smart-select name="sample_smart_single" :options="[
                        'delhi' => 'Delhi',
                        'jaipur' => 'Jaipur',
                        'ahmedabad' => 'Ahmedabad',
                        'surat' => 'Surat',
                        'pune' => 'Pune',
                        'mumbai' => 'Mumbai',
                    ]" selected="jaipur"
                        placeholder="Select city" />
                </x-forms.field>



                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <x-forms.checkbox name="sample_fragile" label="Fragile Cargo" />
                    <x-forms.radio name="sample_priority" value="priority" label="Priority Shipment" checked />
                    <x-forms.switch name="sample_express" label="Express Delivery" />
                </div>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Feedback Components">
                <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.75rem;">
                    <x-feedback.badge variant="neutral">Neutral Badge</x-feedback.badge>
                    <x-feedback.badge variant="success">Success Badge</x-feedback.badge>
                </div>

                <x-feedback.alert title="Info Alert" variant="info">
                    This component library supports consistent props and layout behavior.
                </x-feedback.alert>

                <div style="height: 0.75rem;"></div>
                <x-feedback.toast title="Toast">Booking has been created successfully.</x-feedback.toast>

                <div style="height: 0.75rem;"></div>
                <x-feedback.accordion title="Accordion / Collapse">
                    Expanded content area for optional details.
                </x-feedback.accordion>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Layout and Navigation">
                <x-layout.breadcrumb :items="[['label' => 'Home', 'url' => '/dashboard'], ['label' => 'Sample']]" />

                <div style="height: 0.75rem;"></div>
                <x-layout.tabs :tabs="[
                    ['key' => 'all', 'label' => 'All', 'url' => '#'],
                    ['key' => 'forms', 'label' => 'Forms', 'url' => '#'],
                    ['key' => 'mobile', 'label' => 'Mobile', 'url' => '#'],
                ]" active="all" />

                <div style="height: 1rem;"></div>
                <x-layout.datatable :columns="['Booking', 'Route', 'Status', 'Amount']" :rows="[
                    ['BKG-2026-001', 'Delhi → Jaipur', 'Confirmed', '₹2,300'],
                    ['BKG-2026-002', 'Pune → Surat', 'In Transit', '₹1,850'],
                ]" />

                <div style="height: 0.75rem;"></div>
                <x-layout.pagination :current="2" :total="5" />
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Avatar and Progress">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
                    <x-layout.avatar name="Delhi Hub" />
                    <span>Dispatch Progress</span>
                </div>
                <x-layout.progress :value="68" :max="100" />
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="Mobile Blocks (Server-Driven Preview)">
                <x-mobile.banner title="Save on first booking" subtitle="Use FIRSTLOAD20 and pay less for shared loads."
                    image-url="https://placehold.co/1200x320" cta-label="Book now" cta-url="/inventory" />
                <div style="height: 0.75rem;"></div>
                <x-mobile.coupon title="New User Offer" description="Flat discount on your first booking."
                    code="FIRSTLOAD20" expiry="2026-05-31" />
                <div style="height: 0.75rem;"></div>
                <x-mobile.skeleton :lines="3" />
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="New Form Components">
                <div style="display:grid; gap:0.75rem;">
                    <x-forms.field label="Pickup date">
                        <x-forms.datepicker name="sample_pickup_date" value="2026-05-08" />
                    </x-forms.field>
                    <x-forms.field label="Pickup time">
                        <x-forms.time-picker name="sample_pickup_time" value="09:30" />
                    </x-forms.field>
                    <x-forms.field label="Multi stop selection">
                        <x-forms.multiselect name="sample_stops" :options="[
                            'jaipur' => 'Jaipur',
                            'ahmedabad' => 'Ahmedabad',
                            'surat' => 'Surat',
                            'pune' => 'Pune',
                        ]" :selected="['jaipur', 'surat']" />
                    </x-forms.field>
                    <x-forms.field label="File input">
                        <x-forms.file-input name="sample_docs" multiple />
                    </x-forms.field>
                    <x-forms.drag-drop />
                    <x-forms.image-upload label="Avatar upload preview block" />
                    <x-forms.filter-bar>
                        <x-forms.input placeholder="Filter by route" />
                        <x-actions.button size="sm">Apply Filter</x-actions.button>
                    </x-forms.filter-bar>
                </div>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="New Action + Utility Components">
                <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
                    <x-actions.label>Default Label</x-actions.label>
                    <x-actions.label variant="success">Success Label</x-actions.label>
                    <x-actions.link href="/dashboard">Themed Link</x-actions.link>
                    <x-actions.kbd>⌘K</x-actions.kbd>
                </div>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="New Feedback Components">
                <div style="display:grid; gap:0.75rem;">
                    <x-feedback.chat-bubble sender="system" time="10:20 AM">
                        Driver assigned and heading to pickup point.
                    </x-feedback.chat-bubble>
                    <x-feedback.chat-bubble sender="me" time="10:22 AM">
                        Thanks, please call on arrival.
                    </x-feedback.chat-bubble>
                    <x-feedback.countdown label="Offer expires in" value="01:42:18" />
                    <x-feedback.diff before="Route: Delhi - Jaipur\nETA: 14h"
                        after="Route: Delhi - Jaipur\nETA: 12h 30m" />
                    <x-feedback.tooltip text="This is token-themed tooltip">
                        <x-actions.button size="sm" variant="outline">Hover me</x-actions.button>
                    </x-feedback.tooltip>
                    <x-feedback.stat title="Utilization" value="84%" caption="Last 7 days" />
                    <x-feedback.modal-shell title="Modal Shell Preview" :open="false">
                        This is the reusable modal shell content area.
                    </x-feedback.modal-shell>
                    <x-feedback.alert title="Modal preview note" variant="info">
                        Modal shell component is included but closed by default on this page.
                    </x-feedback.alert>
                </div>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-feedback.card title="New Layout + Navigation Components">
                <div style="display:grid; gap:0.75rem;">
                    <x-layout.calendar month-label="May 2026" :dates="[
                        ['label' => '1'],
                        ['label' => '2'],
                        ['label' => '3'],
                        ['label' => '4'],
                        ['label' => '5'],
                        ['label' => '6'],
                        ['label' => '7'],
                        ['label' => '8', 'active' => true],
                        ['label' => '9'],
                        ['label' => '10'],
                        ['label' => '11'],
                        ['label' => '12'],
                        ['label' => '13'],
                        ['label' => '14'],
                    ]" />
                    <x-layout.divider label="Dock and Drawer" />
                    <x-layout.dock>
                        <x-actions.button size="sm">Home</x-actions.button>
                        <x-actions.button size="sm" variant="outline">Trips</x-actions.button>
                        <x-actions.button size="sm" variant="outline">Wallet</x-actions.button>
                    </x-layout.dock>
                    <x-layout.drawer-sidebar title="Drawer Sidebar">
                        Drawer content preview with navigation items.
                    </x-layout.drawer-sidebar>
                    <x-layout.fab-group>
                        <x-actions.button>+</x-actions.button>
                        <x-actions.button variant="outline">?</x-actions.button>
                    </x-layout.fab-group>
                    <x-layout.list variant="stacked" :items="['List Item One', 'List Item Two', 'List Item Three']" />
                    <x-layout.vertical-tabs :tabs="[
                        ['key' => 'overview', 'label' => 'Overview', 'url' => '#'],
                        ['key' => 'bookings', 'label' => 'Bookings', 'url' => '#'],
                        ['key' => 'reports', 'label' => 'Reports', 'url' => '#'],
                    ]" active="bookings" />
                    <x-layout.carousel :slides="['Slide A', 'Slide B', 'Slide C']" />
                    <x-layout.phone-mockup>
                        <x-feedback.badge variant="success">Mock App Screen</x-feedback.badge>
                    </x-layout.phone-mockup>
                    <x-layout.radial-progress :value="72" />
                    <x-layout.range-slider name="sample_range" value="65" />
                    <x-layout.rating :value="4" />
                    <x-layout.stepper :steps="['Pickup', 'In Transit', 'Delivered']" :current="2" />
                    <x-layout.timeline :items="[
                        ['title' => 'Order Created', 'description' => 'Booked at 9:15 AM'],
                        ['title' => 'Truck Assigned', 'description' => 'Assigned at 10:05 AM'],
                    ]" />
                    <x-layout.chart title="Weekly Loads" :series="[
                        ['label' => 'Mon', 'value' => 35],
                        ['label' => 'Tue', 'value' => 62],
                        ['label' => 'Wed', 'value' => 48],
                        ['label' => 'Thu', 'value' => 80],
                        ['label' => 'Fri', 'value' => 55],
                    ]" />
                </div>
            </x-feedback.card>
        </section>

        <section class="tt-ui-sample-section">
            <x-layout.empty-state title="No pending exceptions" description="All bookings are currently healthy.">
                <x-feedback.badge variant="success">Everything On Track</x-feedback.badge>
            </x-layout.empty-state>
        </section>
    </div>
@endsection
