{{-- Admin Dashboard Placeholder View --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-white mb-0">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    {{-- Dashboard Card Container --}}
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card p-4 p-sm-5">
                <h4 class="text-white mb-3">{{ __('Welcome, Admin!') }}</h4>
                <p class="text-secondary mb-0">
                    {{ __('This is the administrative control panel placeholder. Access granted.') }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
