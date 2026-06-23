{{-- Public Alumni Profile Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Alumni Profile') }}
        </h2>
    </x-slot>

    {{-- Page Styles --}}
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
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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
            transition: all 0.2s ease;
        }
        .skill-badge:hover {
            background-color: #4f46e5;
            color: #ffffff;
            transform: translateY(-1px);
        }
        .social-btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 18px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .social-btn-linkedin {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .social-btn-linkedin:hover {
            background-color: #0369a1;
            color: #ffffff;
        }
        .social-btn-github {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }
        .social-btn-github:hover {
            background-color: #334155;
            color: #ffffff;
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
                <a href="{{ route('alumni.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 fw-medium border-0 px-3 py-2" style="border-radius: 10px;">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('Back to Directory') }}
                </a>
            </div>

            {{-- Feedback Banners --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->has('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ $errors->first('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="profile-card">
                {{-- Profile Header Banner --}}
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-auto text-center text-md-start mb-3 mb-md-0">
                            <img src="{{ $profile->profile_photo_url }}" alt="{{ $alumni->name }}" class="profile-avatar">
                        </div>
                        <div class="col-12 col-md text-center text-md-start">
                            <h1 class="profile-meta-title">{{ $alumni->name }}</h1>
                            <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 mt-2 align-items-center">
                                @if($alumni->isVerified())
                                    <span class="badge-verified">{{ __('Verified Alumni') }}</span>
                                @else
                                    <span class="badge-pending">{{ __('Pending Verification') }}</span>
                                @endif

                                {{-- Mentorship Request Trigger for Students --}}
                                @if(auth()->user()->isStudent() && $alumni->isVerified())
                                    <a href="{{ route('mentorships.create', $alumni) }}" class="btn btn-light btn-sm fw-bold ms-md-3 text-primary shadow-sm" style="border-radius: 8px;" title="{{ __('Request mentorship from ') . $alumni->name }}">
                                        {{ __('Request Mentorship') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profile Body Sections --}}
                <div class="card-body p-4 p-md-5">
                    
                    {{-- Bio Section --}}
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

                        {{-- Career Details --}}
                        <div class="col-12 col-md-6">
                            <h4 class="section-title">{{ __('Career Details') }}</h4>
                            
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

                    {{-- Social Media Profiles --}}
                    <div>
                        <h4 class="section-title">{{ __('Social Media Networks') }}</h4>
                        <div class="d-flex flex-wrap gap-3">
                            @if($profile->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}" target="_blank" class="btn social-btn social-btn-linkedin text-decoration-none d-inline-flex align-items-center">
                                    <svg class="me-2" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle;">
                                        <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/>
                                    </svg>
                                    {{ __('LinkedIn Profile') }}
                                </a>
                            @endif

                            @if($profile->github_url)
                                <a href="{{ $profile->github_url }}" target="_blank" class="btn social-btn social-btn-github text-decoration-none d-inline-flex align-items-center">
                                    <svg class="me-2" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle;">
                                        <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>
                                    </svg>
                                    {{ __('GitHub Profile') }}
                                </a>
                            @endif

                            @if(!$profile->linkedin_url && !$profile->github_url)
                                <span class="value-empty">{{ __('No social media links provided.') }}</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
