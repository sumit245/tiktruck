@extends('main')

@section('content')
    <div style="padding: 1rem 1.25rem; display: grid; gap: 1rem;">
        <h1>Inventory</h1>

        <x-feedback.card title="Quick Filters">
            <x-forms.field label="Route">
                <x-forms.input name="route" placeholder="City to City" />
            </x-forms.field>
            <x-forms.field label="Capacity">
                <x-forms.select name="capacity" :options="['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large']" />
            </x-forms.field>
            <x-actions.button-group>
                <x-actions.button>Apply</x-actions.button>
                <x-actions.button variant="outline">Reset</x-actions.button>
                <x-actions.button href="/components-showcase" variant="outline">View UI Kit</x-actions.button>
            </x-actions.button-group>
        </x-feedback.card>

        <x-layout.datatable
            :columns="['SKU', 'Item', 'Available Volume', 'Warehouse']"
            :rows="[
                ['SKU-001', 'Garment Parcel', '12 m³', 'Delhi Hub'],
                ['SKU-002', 'Consumer Goods', '8 m³', 'Jaipur Hub'],
            ]"
        />

        <x-layout.pagination :current="1" :total="3" />
    </div>
@endsection
