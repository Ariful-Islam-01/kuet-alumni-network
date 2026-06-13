{{-- Student Dashboard Placeholder View --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-white mb-0">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    {{-- Dashboard Card Container --}}
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card p-4 p-sm-5">
                <h4 class="text-white mb-3">{{ __('Welcome, Student!') }}</h4>
                <p class="text-secondary mb-0">
                    {{ __('This is the student dashboard placeholder. Your student access is active.') }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
