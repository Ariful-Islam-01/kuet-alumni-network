{{-- Job Listing Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fs-4 fw-bold text-dark mb-0">
                {{ __('Job & Internship Board') }}
            </h1>
            {{-- Alumni specific panel navigation controls --}}
            @if(auth()->user()->isAlumni())
                <div class="d-flex gap-2">
                    <a href="{{ route('jobs.my-jobs') }}" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Manage your job postings') }}">
                        {{ __('My Job Posts') }}
                    </a>
                    <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Post a new job or internship opportunity') }}">
                        <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('Post Job') }}
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    {{-- Page Styles --}}
    <style>
        .jobs-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .job-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .job-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }
        .badge-type {
            background-color: #e0e7ff;
            color: #4f46e5;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .badge-mode {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 50px;
        }
        .meta-text {
            font-size: 0.88rem;
            color: #64748b;
        }
        .pagination {
            gap: 4px;
        }
        .page-item .page-link {
            border-radius: 8px !important;
            color: #4f46e5;
            border-color: #e2e8f0;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .page-item.active .page-link {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }
    </style>

    <div class="container py-5">
        <div class="jobs-container">

            {{-- Live Search Input --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #f8fafc;">
                <label for="job-search" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Live Search Jobs') }}</label>
                <input type="text" id="job-search" class="form-control" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" placeholder="{{ __('Search by title, company, location, employment type...') }}">
            </div>

            {{-- Empty State Alert & Results Container --}}
            <div id="job-results-wrapper">
                @if ($jobs->isEmpty())
                    <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                        <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No job openings available.') }}</h2>
                        <p class="text-muted mb-0 small">{{ __('Please check back later for active job or internship board updates.') }}</p>
                    </div>
                @else
                    {{-- Jobs Grid Listing --}}
                    <div class="d-flex flex-column gap-4 mb-5">
                        @foreach ($jobs as $job)
                            <article class="job-card card border-0 p-4 shadow-sm position-relative">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-8">
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <span class="badge-type">{{ $job->employment_type }}</span>
                                            <span class="badge-mode">{{ $job->job_type }}</span>
                                        </div>
                                        <h2 class="h5 fw-bold text-dark mb-1">{{ $job->title }}</h2>
                                        <h3 class="h6 text-secondary fw-semibold mb-3">{{ $job->company }}</h3>

                                        <div class="d-flex flex-wrap gap-3 meta-text mb-3 mb-md-0">
                                            <span class="d-inline-flex align-items-center">
                                                <svg class="me-1 text-secondary" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="vertical-align: middle;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $job->location ?: __('Location Unspecified') }}
                                            </span>
                                            <span class="d-inline-flex align-items-center">
                                                <svg class="me-1 text-secondary" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="vertical-align: middle;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ __('Deadline: ') }}{{ $job->application_deadline ? $job->application_deadline->format('M d, Y') : __('No Deadline') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 text-start text-md-end mt-3 mt-md-0">
                                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary px-4 py-2 fw-semibold" style="border-radius: 8px;" title="{{ __('View details for ') . $job->title }}">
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
                            <div class="spinner-border text-primary mb-3" role="status"></div>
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
                        let jobsHtml = '<div class="d-flex flex-column gap-4 mb-5">';
                        filtered.forEach(item => {
                            jobsHtml += `
                                <article class="job-card card border-0 p-4 shadow-sm position-relative">
                                    <div class="row align-items-center">
                                        <div class="col-12 col-md-8">
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="badge-type">${item.employment_type || ''}</span>
                                                <span class="badge-mode">${item.job_type || ''}</span>
                                            </div>
                                            <h2 class="h5 fw-bold text-dark mb-1">${item.title}</h2>
                                            <h3 class="h6 text-secondary fw-semibold mb-3">${item.company}</h3>
                                            <div class="d-flex flex-wrap gap-3 meta-text mb-3 mb-md-0">
                                                <span>${item.location || 'Location Unspecified'}</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 text-start text-md-end mt-3 mt-md-0">
                                            <a href="/jobs/${item.id}" class="btn btn-outline-primary px-4 py-2 fw-semibold" style="border-radius: 8px;">View Details</a>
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
