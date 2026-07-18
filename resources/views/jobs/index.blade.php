{{-- Job Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-1">
                    {{ __('Job & Career Board') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Explore career opportunities within the KUET alumni network and partner corporations.') }}</p>
            </div>
            @if(auth()->user()->isAlumni())
                <div class="d-flex gap-2">
                    <a href="{{ route('jobs.my-jobs') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2" title="{{ __('Manage your job postings') }}">
                        {{ __('My Job Posts') }}
                    </a>
                    <a href="{{ route('jobs.create') }}" class="btn btn-brand btn-sm fw-semibold px-3 py-2" title="{{ __('Post a new job or internship opportunity') }}">
                        <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('Post Job') }}
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row g-4">

            {{-- Main Content: Search + Results --}}
            <div class="col-12 col-lg-8">

                {{-- Live Search Card --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #ffffff;">
                    <label for="job-search" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Live Search Opportunities') }}</label>
                    <div class="position-relative">
                        <input type="text" id="job-search" class="form-control ps-5" style="border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 12px 16px;" placeholder="{{ __('Search by title, company, location, employment type...') }}">
                        <svg class="position-absolute text-muted" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="left: 14px; top: 14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                {{-- Empty State Alert & Results Container --}}
                <div id="job-results-wrapper">
                    @if ($jobs->isEmpty())
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                            <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No job openings available.') }}</h2>
                            <p class="text-muted mb-0 small">{{ __('Please check back later for active job or internship board updates.') }}</p>
                        </div>
                    @else
                        {{-- Jobs Grid Listing --}}
                        <div class="d-flex flex-column gap-3 mb-4">
                            @foreach ($jobs as $job)
                                <article class="card card-hover border-0 p-4 shadow-sm bg-white position-relative" style="border-radius: 14px;">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="badge badge-green rounded-pill px-3 py-1">{{ $job->employment_type }}</span>
                                                <span class="badge badge-gray rounded-pill px-3 py-1">{{ $job->job_type }}</span>
                                                @if($job->status === 'Open')
                                                    <span class="badge badge-blue rounded-pill px-3 py-1">{{ __('Open') }}</span>
                                                @else
                                                    <span class="badge badge-red rounded-pill px-3 py-1">{{ __('Closed') }}</span>
                                                @endif
                                            </div>
                                            <h2 class="h5 fw-bold text-dark mb-1">{{ $job->title }}</h2>
                                            <h3 class="h6 text-brand fw-semibold mb-3">{{ $job->company }}</h3>

                                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                                <span class="d-inline-flex align-items-center">
                                                    <svg class="me-1 text-secondary" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    {{ $job->location ?: __('Location Unspecified') }}
                                                </span>
                                                <span class="d-inline-flex align-items-center">
                                                    <svg class="me-1 text-secondary" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    {{ __('Deadline: ') }}{{ $job->application_deadline ? $job->application_deadline->format('M d, Y') : __('No Deadline') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 text-start text-md-end mt-3 mt-md-0">
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-brand px-4 py-2 fw-semibold btn-sm" title="{{ __('View details for ') . $job->title }}">
                                                {{ __('View Details') }}
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        {{-- Pagination Links --}}
                        @if ($jobs->hasPages())
                            <nav class="d-flex justify-content-center" aria-label="{{ __('Job Board Pagination') }}">
                                {{ $jobs->links() }}
                            </nav>
                        @endif
                    @endif
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">{{ __('Career Board Info') }}</h5>
                    <p class="text-muted small mb-3">{{ __('Opportunities listed here are posted directly by verified KUET alumni and trusted partner organizations.') }}</p>
                    <div class="p-3 rounded-3" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                        <span class="fw-bold text-brand d-block mb-1" style="font-size: 0.85rem;">{{ __('For Alumni Recruiter:') }}</span>
                        <span class="text-secondary small d-block">{{ __('Post openings from your company to reach top engineering talent from KUET.') }}</span>
                    </div>
                </div>

                @if(auth()->user()->isStudent())
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
                        <h5 class="fw-bold mb-2">{{ __('My Applications') }}</h5>
                        <p class="small opacity-875 mb-3">{{ __('Track the status of all your submitted job applications in one place.') }}</p>
                        <a href="{{ route('applications.my') }}" class="btn btn-light text-brand fw-bold btn-sm rounded-2">
                            {{ __('View My Applications') }}
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Native Fetch API Job Live Search Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Debounce helper
            function debounce(func, wait = 400) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            // Reusable Fetch API helper
            async function fetchApi(url) {
                const response = await fetch(url, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return await response.json();
            }

            const jobSearchInput = document.getElementById('job-search');
            const jobResultsWrapper = document.getElementById('job-results-wrapper');

            if (jobSearchInput && jobResultsWrapper) {
                const initialJobHtml = jobResultsWrapper.innerHTML;

                const performJobSearch = debounce(async () => {
                    const query = jobSearchInput.value.trim().toLowerCase();

                    if (!query) {
                        jobResultsWrapper.innerHTML = initialJobHtml;
                        return;
                    }

                    // Loading state
                    jobResultsWrapper.innerHTML = `
                        <div class="alert alert-light text-center py-5 border-0 shadow-sm rounded-4">
                            <div class="spinner-border text-success mb-3" role="status"></div>
                            <h5 class="fw-bold text-dark mb-0">Searching...</h5>
                        </div>
                    `;

                    try {
                        // Fetch jobs via REST API
                        const res = await fetchApi("{{ url('/api/jobs') }}");
                        const jobList = Array.isArray(res) ? res : (res.data || []);

                        // Filter jobs dynamically
                        const filtered = jobList.filter(item => {
                            const title = (item.title || '').toLowerCase();
                            const company = (item.company || '').toLowerCase();
                            const location = (item.location || '').toLowerCase();
                            const empType = (item.employment_type || '').toLowerCase();
                            const jobType = (item.job_type || '').toLowerCase();

                            return title.includes(query) || company.includes(query) || location.includes(query) || empType.includes(query) || jobType.includes(query);
                        });

                        if (filtered.length === 0) {
                            // Empty state
                            jobResultsWrapper.innerHTML = `
                                <div class="alert alert-warning text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                    <h5 class="fw-bold mb-2 text-dark">No matching results found.</h5>
                                    <p class="text-muted mb-0 small">Try adjusting your search keywords.</p>
                                </div>
                            `;
                            return;
                        }

                        // Render DOM items
                        let jobsHtml = '<div class="d-flex flex-column gap-3 mb-4">';
                        filtered.forEach(item => {
                            jobsHtml += `
                                <article class="card card-hover border-0 p-4 shadow-sm bg-white position-relative" style="border-radius: 14px;">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="badge badge-green rounded-pill px-3 py-1">${item.employment_type || ''}</span>
                                                <span class="badge badge-gray rounded-pill px-3 py-1">${item.job_type || ''}</span>
                                            </div>
                                            <h2 class="h5 fw-bold text-dark mb-1">${item.title}</h2>
                                            <h3 class="h6 text-brand fw-semibold mb-3">${item.company}</h3>
                                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                                <span>${item.location || 'Location Unspecified'}</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 text-start text-md-end mt-3 mt-md-0">
                                            <a href="/jobs/${item.id}" class="btn btn-outline-brand px-4 py-2 fw-semibold btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </article>
                            `;
                        });
                        jobsHtml += '</div>';

                        jobResultsWrapper.innerHTML = jobsHtml;
                    } catch (error) {
                        // Error state
                        jobResultsWrapper.innerHTML = `
                            <div class="alert alert-danger text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                <h5 class="fw-bold mb-2 text-dark">Unable to load results.</h5>
                                <p class="text-muted mb-0 small">Please try again.</p>
                            </div>
                        `;
                    }
                }, 400);

                jobSearchInput.addEventListener('input', performJobSearch);
            }
        });
    </script>
</x-app-layout>
