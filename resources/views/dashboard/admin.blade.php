{{-- Admin Dashboard Placeholder View --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-white mb-0">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    {{-- Dashboard Card Container --}}
    <div class="row">
        <div class="col-12 col-md-8 mx-auto mt-4">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
                <div class="card-body p-4 p-sm-5 text-white">
                    <h4 class="fw-bold mb-3">{{ __('Welcome, Admin!') }}</h4>
                    <p class="text-indigo-200 mb-4" style="color: #c7d2fe; font-size: 0.95rem;">
                        {{ __('This is the administrative control panel. Access granted.') }}
                    </p>
                    <a href="{{ route('admin.verifications.index') }}" class="btn btn-light fw-bold px-4 py-2" style="border-radius: 10px; color: #312e81;">
                        <svg class="me-2" width="18" height="18" fill="currentColor" viewBox="0 0 20 20" style="display: inline-block; vertical-align: -2px;">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                        </svg>
                        {{ __('Manage Alumni Verifications') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
