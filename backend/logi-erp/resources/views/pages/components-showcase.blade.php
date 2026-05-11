@extends('main')

@section('content')
    <div style="padding: 1rem 1.25rem; display: grid; gap: 1rem;">
        <h1>Reusable Components Showcase</h1>

        <x-layout.breadcrumb :items="[
            ['label' => 'Home', 'url' => '/dashboard'],
            ['label' => 'UI Kit'],
        ]" />

        <x-layout.tabs :tabs="[
            ['key' => 'forms', 'label' => 'Forms', 'url' => '#forms'],
            ['key' => 'tables', 'label' => 'Data', 'url' => '#tables'],
            ['key' => 'mobile', 'label' => 'Mobile Blocks', 'url' => '#mobile'],
        ]" active="forms" />

        <x-feedback.card title="Actions">
            <x-actions.button-group>
                <x-actions.button>Primary</x-actions.button>
                <x-actions.button variant="outline">Outline</x-actions.button>
                <x-buttons.iconbutton iconFamily="lni lni" icon=" lni-plus" label="Legacy Icon Button" />
            </x-actions.button-group>
        </x-feedback.card>

        <x-feedback.card title="Forms" id="forms">
            <x-forms.field label="Route name" for="route_name" hint="Use Pickup to Drop format">
                <x-forms.input id="route_name" name="route_name" placeholder="Delhi to Jaipur"
                    aria-describedby="route_name-hint" />
            </x-forms.field>
            <x-forms.field label="Vehicle type" for="vehicle_type">
                <x-forms.select id="vehicle_type" name="vehicle_type" :options="['mini' => 'Mini Truck', 'full' => 'Full Truck']" />
            </x-forms.field>
            <x-forms.field label="Cargo tags" for="showcase_smart_tags">
                <x-forms.smart-select id="showcase_smart_tags" name="showcase_smart_tags" :multiple="true"
                    placeholder="Search and select tags" :options="[
                        'dry' => 'Dry goods',
                        'reefer' => 'Temperature controlled',
                        'hazmat' => 'Hazmat',
                        'fragile' => 'Fragile',
                    ]" :selected="['dry', 'fragile']" />
            </x-forms.field>
            <x-forms.checkbox name="fragile" label="Fragile cargo" />
            <x-forms.switch name="express" label="Express delivery" />
        </x-feedback.card>

        <x-feedback.alert title="Heads up" variant="info">
            All components support consistent variant/size/state conventions.
        </x-feedback.alert>

        <x-layout.datatable
            id="tables"
            :columns="['Booking ID', 'Route', 'Status', 'Amount']"
            :rows="[
                ['BKG-1001', 'Delhi → Jaipur', 'Confirmed', '₹2,300'],
                ['BKG-1002', 'Surat → Pune', 'In Transit', '₹1,850'],
            ]"
        />

        <x-layout.pagination :current="1" :total="5" />

        <x-feedback.card title="Mobile Blocks" id="mobile">
            <x-mobile.banner
                title="Save on first booking"
                subtitle="Use code FIRSTLOAD20 on checkout."
                image-url="https://placehold.co/1200x320"
                cta-label="Book now"
                cta-url="/inventory"
            />
            <div style="height: 0.75rem;"></div>
            <x-mobile.coupon
                title="New user coupon"
                description="Flat off on shared truck load."
                code="FIRSTLOAD20"
                expiry="2026-05-31"
            />
            <div style="height: 0.75rem;"></div>
            <x-mobile.skeleton :lines="3" />
        </x-feedback.card>

        <x-feedback.accordion title="Shipment timeline preview">
            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                <x-layout.avatar name="Delhi Hub" />
                <span>Picked from Delhi Hub</span>
            </div>
            <x-layout.progress :value="62" :max="100" />
        </x-feedback.accordion>

        <x-layout.empty-state title="No delayed shipments" description="Everything is on time.">
            <x-feedback.badge variant="success">Operationally Healthy</x-feedback.badge>
        </x-layout.empty-state>
    </div>
@endsection
