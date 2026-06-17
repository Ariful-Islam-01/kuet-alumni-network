{{-- Alumni Verification Details Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Alumni Verification Details') }}
        </h2>
    </x-slot>

    {{-- Custom Page Styles matching read-only profile look --}}
    <style>
        .profile-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .profile-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #ffffff;
            padding: 40px 30px;
            position: relative;
        }
        .profile-avatar {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            background-color: #ffffff;
        }
        .profile-meta-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }
        .profile-meta-subtitle {
            font-size: 0.95rem;
            color: #c7d2fe;
            margin-bottom: 12px;
        }
        .badge-role {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-verified {
            background-color: #10b981;
            color: #ffffff;
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .badge-pending {
            background-color: #f59e0b;
            color: #ffffff;
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e1b4b;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .info-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 1rem;
            color: #1e293b;
            font-weight: 500;
        }
        .skill-badge {
            background-color: #f0f2ff;
            color: #4f46e5;
            font-size: 0.85rem;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 500;
            display: inline-block;
            margin-right: 8px;
            margin-bottom: 8px;
            border: 1px solid #e0e7ff;
        }
        .value-empty {
            font-style: italic;
            color: #94a3b8;
            font-weight: 400;
        }
    </style>

    <div class="container py-5">
        <div class="profile-container">

            {{-- Back Navigation --}}
            <div class="mb-4">
                <a href="{{ route('admin.verifications.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to Verification List') }}
                </a>
            </div>

            <div class="profile-card">
                {{-- Profile Header Banner --}}
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-auto text-center text-md-start mb-3 mb-md-0">
                            <img src="{{ $profile->profile_photo_url }}" alt="{{ $alumni->name }}" class="profile-avatar">
                        </div>
                        <div class="col-12 col-md text-center text-md-start">
                            <h1 class="profile-meta-title">{{ $alumni->name }}</h1>
                            <p class="profile-meta-subtitle mb-2">
                                {{ $alumni->email }}
                            </p>
                            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                                <span class="badge-role">{{ $alumni->role }}</span>
                                @if($alumni->isVerified())
                                    <span class="badge-verified">{{ __('Verified Alumni') }}</span>
                                @else
                                    <span class="badge-pending">{{ __('Pending Verification') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profile Body Sections (Read-only) --}}
                <div class="card-body p-4 p-md-5">

                    {{-- Biography Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Autobiography') }}</h4>
                        <div class="p-3 bg-light rounded-3 text-secondary" style="font-size: 0.95rem; line-height: 1.6;">
                            @if($profile->bio)
                                {!! nl2br(e($profile->bio)) !!}
                            @else
                                <span class="value-empty">{{ __('No biography has been added yet.') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-4">
                        {{-- Academic Details --}}
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <h4 class="section-title">{{ __('Academic details') }}</h4>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Department') }}</div>
                                <div class="info-value">
                                    {{ $profile->department ?: __('Not Specified') }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Batch') }}</div>
                                <div class="info-value">
                                    {{ $profile->batch ?: __('Not Specified') }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Graduation Year') }}</div>
                                <div class="info-value">
                                    {{ $profile->graduation_year ?: __('Not Specified') }}
                                </div>
                            </div>
                        </div>

                        {{-- Career & Contact Details --}}
                        <div class="col-12 col-md-6">
                            <h4 class="section-title">{{ __('Career & Contact') }}</h4>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Current Company') }}</div>
                                <div class="info-value">
                                    {{ $profile->company ?: __('Not Specified') }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Designation') }}</div>
                                <div class="info-value">
                                    {{ $profile->designation ?: __('Not Specified') }}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">{{ __('Phone Number') }}</div>
                                <div class="info-value">
                                    {{ $profile->phone ?: __('Not Specified') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Address Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Geographical Address') }}</h4>
                        <div class="info-value">
                            @if($profile->address)
                                {!! nl2br(e($profile->address)) !!}
                            @else
                                <span class="value-empty">{{ __('No address details provided.') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Skills Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Professional Skills') }}</h4>
                        <div>
                            @php
                                $skillsList = $profile->skills 
                                    ? array_filter(array_map('trim', explode(',', $profile->skills))) 
                                    : [];
                            @endphp

                            @if(count($skillsList) > 0)
                                @foreach($skillsList as $skill)
                                    <span class="skill-badge">{{ $skill }}</span>
                                @endforeach
                            @else
                                <span class="value-empty">{{ __('No professional skills listed.') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Social Media Networks --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Social Media Networks') }}</h4>
                        <div class="d-flex flex-wrap gap-3">
                            @if($profile->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}" target="_blank" class="btn btn-outline-info d-inline-flex align-items-center gap-2 px-3 py-2 text-decoration-none" style="border-radius: 10px;">
                                    {{ __('LinkedIn Profile') }}
                                </a>
                            @endif

                            @if($profile->github_url)
                                <a href="{{ $profile->github_url }}" target="_blank" class="btn btn-outline-dark d-inline-flex align-items-center gap-2 px-3 py-2 text-decoration-none" style="border-radius: 10px;">
                                    {{ __('GitHub Profile') }}
                                </a>
                            @endif

                            @if(!$profile->linkedin_url && !$profile->github_url)
                                <span class="value-empty">{{ __('No social media links provided.') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Verification Action Section (Approve / Reject forms) --}}
                    <div class="border-top pt-4 mt-5">
                        <h4 class="section-title">{{ __('Verification Decision') }}</h4>
                        <div class="d-flex flex-wrap gap-3 justify-content-end">
                            
                            {{-- Reject Form --}}
                            <form action="{{ route('admin.verifications.reject', $alumni) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to reject this verification?') }}')">
                                @csrf
                                <button type="submit" class="btn btn-danger fw-semibold px-4 py-2" style="border-radius: 10px;">
                                    <svg class="me-1" width="18" height="18" fill="currentColor" viewBox="0 0 20 20" style="display: inline-block; vertical-align: -2px;">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ __('Reject Application') }}
                                </button>
                            </form>

                            {{-- Approve Form --}}
                            <form action="{{ route('admin.verifications.approve', $alumni) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to approve this verification?') }}')">
                                @csrf
                                <button type="submit" class="btn btn-success fw-semibold px-4 py-2" style="border-radius: 10px;">
                                    <svg class="me-1" width="18" height="18" fill="currentColor" viewBox="0 0 20 20" style="display: inline-block; vertical-align: -2px;">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ __('Approve & Verify') }}
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
