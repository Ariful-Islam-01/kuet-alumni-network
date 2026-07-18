{{-- Public Alumni Profile Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Alumni Profile') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Public verified profile details for ') . $alumni->name }}</p>
            </div>
            <a href="{{ route('alumni.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Back to Directory') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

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

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
                    {{-- Profile Header Banner --}}
                    <div class="p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); position: relative;">
                        <div class="row align-items-center g-4">
                            <div class="col-12 col-md-auto text-center text-md-start">
                                <img src="{{ $profile->profile_photo_url }}" alt="{{ $alumni->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 4px solid rgba(255,255,255,0.2);">
                            </div>
                            <div class="col-12 col-md text-center text-md-start">
                                <h1 class="h3 fw-bold text-white mb-1">{{ $alumni->name }}</h1>
                                <p class="text-white-50 mb-2">{{ $profile->designation ?: __('Designation Unspecified') }} {{ $profile->company ? __('at ') . $profile->company : '' }}</p>

                                <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 align-items-center">
                                    @if($alumni->isVerified())
                                        <span class="badge badge-green rounded-pill px-3 py-1.5 fw-semibold small">{{ __('Verified Alumni') }}</span>
                                    @else
                                        <span class="badge badge-amber rounded-pill px-3 py-1.5 fw-semibold small">{{ __('Pending Verification') }}</span>
                                    @endif

                                    {{-- Mentorship Request Trigger for Students --}}
                                    @if(auth()->user()->isStudent() && $alumni->isVerified())
                                        <a href="{{ route('mentorships.create', $alumni) }}" class="btn btn-brand btn-sm fw-bold ms-md-3" style="border-radius: 8px;" title="{{ __('Request mentorship from ') . $alumni->name }}">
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
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Autobiography') }}</h4>
                            <div class="p-3 bg-light rounded-3 text-secondary" style="font-size: 0.95rem; line-height: 1.6;">
                                @if($profile->bio)
                                    {!! nl2br(e($profile->bio)) !!}
                                @else
                                    <span class="text-muted fst-italic">{{ __('No biography has been added yet.') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-5 g-4">
                            {{-- Academic Details --}}
                            <div class="col-12 col-md-6">
                                <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Academic Details') }}</h4>

                                <div class="mb-3">
                                    <div class="text-secondary small fw-semibold text-uppercase">{{ __('Department') }}</div>
                                    <div class="fw-semibold text-dark">{{ $profile->department ?: __('Not Specified') }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-secondary small fw-semibold text-uppercase">{{ __('Batch') }}</div>
                                    <div class="fw-semibold text-dark">{{ $profile->batch ?: __('Not Specified') }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-secondary small fw-semibold text-uppercase">{{ __('Graduation Year') }}</div>
                                    <div class="fw-semibold text-dark">{{ $profile->graduation_year ?: __('Not Specified') }}</div>
                                </div>
                            </div>

                            {{-- Career Details --}}
                            <div class="col-12 col-md-6">
                                <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Career Details') }}</h4>

                                <div class="mb-3">
                                    <div class="text-secondary small fw-semibold text-uppercase">{{ __('Current Company') }}</div>
                                    <div class="fw-semibold text-dark">{{ $profile->company ?: __('Not Specified') }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="text-secondary small fw-semibold text-uppercase">{{ __('Designation') }}</div>
                                    <div class="fw-semibold text-dark">{{ $profile->designation ?: __('Not Specified') }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Skills Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Professional Skills') }}</h4>
                            <div>
                                @php
                                    $skillsList = $profile->skills 
                                        ? array_filter(array_map('trim', explode(',', $profile->skills))) 
                                        : [];
                                @endphp

                                @if(count($skillsList) > 0)
                                    @foreach($skillsList as $skill)
                                        <span class="badge badge-green rounded-3 px-3 py-2 me-2 mb-2 font-monospace">{{ $skill }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted fst-italic">{{ __('No professional skills listed.') }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Social Media Profiles --}}
                        <div>
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Social Media Networks') }}</h4>
                            <div class="d-flex flex-wrap gap-3">
                                @if($profile->linkedin_url)
                                    <a href="{{ $profile->linkedin_url }}" target="_blank" class="btn btn-sm btn-outline-brand fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/>
                                        </svg>
                                        {{ __('LinkedIn Profile') }}
                                    </a>
                                @endif

                                @if($profile->github_url)
                                    <a href="{{ $profile->github_url }}" target="_blank" class="btn btn-sm btn-light border text-dark fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>
                                        </svg>
                                        {{ __('GitHub Profile') }}
                                    </a>
                                @endif

                                @if(!$profile->linkedin_url && !$profile->github_url)
                                    <span class="text-muted fst-italic">{{ __('No social media links provided.') }}</span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
