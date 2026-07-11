{{-- Alumni Directory Index View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Alumni Directory') }}
        </h1>
    </x-slot>

    {{-- Custom Page Styles for Premium Design & Pagination --}}
    <style>
        .directory-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .alumni-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            height: 100%;
        }
        .alumni-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        }
        .alumni-avatar {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #f1f5f9;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .info-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 0.88rem;
            color: #334155;
            font-weight: 500;
        }
        .badge-verified {
            background-color: #ecfdf5;
            color: #059669;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            border: 1px solid #a7f3d0;
        }
        /* Custom Pagination styles to match indigo theme */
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
        .page-item:not(.active) .page-link:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #3730a3;
        }
    </style>

    <div class="container py-5">
        <div class="directory-container">

            {{-- Advanced Search & Filtering Section (Bootstrap Form) --}}
            <section class="card shadow-sm border-0 rounded-4 mb-5" style="background-color: #f8fafc; border: 1px solid rgba(0,0,0,0.04) !important;" aria-label="{{ __('Alumni Search and Filters') }}">
                <div class="card-body p-4">
                    <form action="{{ route('alumni.index') }}" method="GET" class="row g-3" role="search" aria-label="{{ __('Filter Alumni') }}">
                        {{-- Search Input (Name, Skills, Designation, Company, Dept, Batch, Year) --}}
                        <div class="col-12 col-md-4">
                            <label for="search" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Search Keywords') }}</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control @error('search') is-invalid @enderror" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" placeholder="{{ __('Name, skills, company...') }}" aria-label="{{ __('Search Keywords') }}">
                            @error('search')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Department Filter Dropdown --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="department" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Department') }}</label>
                            <select name="department" id="department" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" aria-label="{{ __('Filter by Department') }}">
                                <option value="">{{ __('All Departments') }}</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Batch Filter Dropdown --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="batch" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Batch') }}</label>
                            <select name="batch" id="batch" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" aria-label="{{ __('Filter by Batch') }}">
                                <option value="">{{ __('All Batches') }}</option>
                                @foreach($batches as $b)
                                    <option value="{{ $b }}" {{ request('batch') == $b ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Graduation Year Filter Dropdown --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="graduation_year" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Grad Year') }}</label>
                            <select name="graduation_year" id="graduation_year" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" aria-label="{{ __('Filter by Graduation Year') }}">
                                <option value="">{{ __('All Years') }}</option>
                                @foreach($graduationYears as $year)
                                    <option value="{{ $year }}" {{ request('graduation_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Company Name Input --}}
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="company" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Company') }}</label>
                            <input type="text" name="company" id="company" value="{{ request('company') }}" class="form-control" style="border-radius: 8px; border: 1px solid #cbd5e1; padding: 10px 14px;" placeholder="{{ __('e.g., Google') }}" aria-label="{{ __('Filter by Company name') }}">
                        </div>

                        {{-- Buttons --}}
                        <div class="col-12 d-flex gap-2 justify-content-end align-items-center mt-3 pt-2 border-top" style="border-top: 1px solid #e2e8f0 !important;">
                            @if(request()->filled('search') || request()->filled('department') || request()->filled('batch') || request()->filled('graduation_year') || request()->filled('company'))
                                <a href="{{ route('alumni.index') }}" class="btn btn-outline-secondary px-4 py-2 small fw-semibold" style="border-radius: 8px;" title="{{ __('Reset search criteria') }}">
                                    {{ __('Reset Filters') }}
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary px-4 py-2 small fw-semibold" style="border-radius: 8px;" title="{{ __('Apply search and filters') }}">
                                <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline-block; vertical-align: -2px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                {{ __('Filter') }}
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- Empty States & Results Section --}}
            <div id="alumni-results-wrapper">
                @if ($alumni->isEmpty())
                    {{-- Search matching empty alert --}}
                    @if (request()->filled('search') || request()->filled('department') || request()->filled('batch') || request()->filled('graduation_year') || request()->filled('company'))
                        <div class="alert alert-warning text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                            <svg class="text-warning mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No alumni match your search criteria.') }}</h2>
                            <p class="text-muted mb-0 small">{{ __('Try adjusting your keywords or clearing the active filters.') }}</p>
                        </div>
                    {{-- Default empty directory state --}}
                    @else
                        <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                            <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No verified alumni found.') }}</h2>
                            <p class="text-muted mb-0 small">{{ __('Please check back later as more profiles get approved.') }}</p>
                        </div>
                    @endif
                @else
                    {{-- Responsive Grid of Alumni Cards --}}
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                        @foreach ($alumni as $user)
                            <div class="col">
                                <article class="alumni-card card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                    <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                                        
                                        {{-- Profile Photo --}}
                                        <div class="mb-3">
                                            <img src="{{ $user->profile?->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="{{ $user->name }}" class="alumni-avatar">
                                        </div>

                                        {{-- Full Name & Verified Status badge --}}
                                        <h3 class="h6 fw-bold text-dark mb-1">{{ $user->name }}</h3>
                                        <div class="mb-3">
                                            <span class="badge-verified">
                                                <svg class="me-1" width="10" height="10" fill="currentColor" viewBox="0 0 20 20" style="display: inline-block; vertical-align: -1px;">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ __('Verified') }}
                                            </span>
                                        </div>

                                        {{-- Career Information --}}
                                        <div class="mb-3 text-secondary" style="font-size: 0.88rem;">
                                            <div class="fw-bold text-dark mb-1">{{ $user->profile?->designation ?: __('Designation Unspecified') }}</div>
                                            <div class="text-muted text-truncate px-2" style="max-width: 220px;">{{ $user->profile?->company ?: __('Company Unspecified') }}</div>
                                        </div>

                                        {{-- Academic Details --}}
                                        <div class="w-100 border-top pt-3 mt-auto">
                                            <div class="row g-2 text-start text-muted" style="font-size: 0.8rem;">
                                                <div class="col-12 text-truncate">
                                                    <span class="info-label">{{ __('Dept:') }}</span>
                                                    <span class="info-value text-dark">{{ $user->profile?->department ?: __('N/A') }}</span>
                                                </div>
                                                <div class="col-6">
                                                    <span class="info-label">{{ __('Batch:') }}</span>
                                                    <span class="info-value text-dark">{{ $user->profile?->batch ?: __('N/A') }}</span>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <span class="info-label">{{ __('Grad:') }}</span>
                                                    <span class="info-value text-dark">{{ $user->profile?->graduation_year ?: __('N/A') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    {{-- Actions --}}
                                    <div class="card-footer bg-white border-0 p-4 pt-0">
                                        <a href="{{ route('alumni.show', $user) }}" class="btn btn-outline-primary w-100 py-2 fw-semibold" style="border-radius: 10px;" title="{{ __('View profile details for ') . $user->name }}">
                                            {{ __('View Profile') }}
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination Links Wrapper --}}
                    @if ($alumni->hasPages())
                        <nav class="d-flex justify-content-center" aria-label="{{ __('Alumni Directory Pagination') }}">
                            {{ $alumni->links() }}
                        </nav>
                    @endif
                @endif
            </div>

        </div>
    </div>

    {{-- Native Fetch API Live Search Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Debounce helper: delays execution by 400ms to avoid unnecessary API requests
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

            const searchInput = document.getElementById('search');
            const resultsWrapper = document.getElementById('alumni-results-wrapper');

            if (searchInput && resultsWrapper) {
                const initialHtml = resultsWrapper.innerHTML;

                const performLiveSearch = debounce(async () => {
                    const query = searchInput.value.trim().toLowerCase();

                    if (!query) {
                        resultsWrapper.innerHTML = initialHtml;
                        return;
                    }

                    // Loading State
                    resultsWrapper.innerHTML = `
                        <div class="alert alert-light text-center py-5 border-0 shadow-sm rounded-4">
                            <div class="spinner-border text-primary mb-3" role="status"></div>
                            <h5 class="fw-bold text-dark mb-0">Searching...</h5>
                        </div>
                    `;

                    try {
                        // Fetch logic using Native Fetch API
                        const res = await fetchApi("{{ url('/api/alumni') }}");
                        const alumniList = Array.isArray(res) ? res : (res.data || []);

                        // Filter results dynamically
                        const filtered = alumniList.filter(item => {
                            const name = (item.name || '').toLowerCase();
                            const dept = (item.department || '').toLowerCase();
                            const company = (item.current_company || '').toLowerCase();
                            const designation = (item.designation || '').toLowerCase();
                            const batch = (item.batch || '').toLowerCase();
                            const year = String(item.graduation_year || '');

                            return name.includes(query) || dept.includes(query) || company.includes(query) || designation.includes(query) || batch.includes(query) || year.includes(query);
                        });

                        if (filtered.length === 0) {
                            // Empty State
                            resultsWrapper.innerHTML = `
                                <div class="alert alert-warning text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                    <h5 class="fw-bold mb-2 text-dark">No matching results found.</h5>
                                    <p class="text-muted mb-0 small">Try adjusting your search keywords.</p>
                                </div>
                            `;
                            return;
                        }

                        // DOM updates
                        let cardsHtml = '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">';
                        filtered.forEach(item => {
                            cardsHtml += `
                                <div class="col">
                                    <article class="alumni-card card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                        <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                                            <div class="mb-3">
                                                <img src="${item.photo || '/images/default-avatar.png'}" alt="${item.name}" class="alumni-avatar">
                                            </div>
                                            <h3 class="h6 fw-bold text-dark mb-1">${item.name}</h3>
                                            <div class="mb-3">
                                                <span class="badge-verified">Verified</span>
                                            </div>
                                            <div class="mb-3 text-secondary" style="font-size: 0.88rem;">
                                                <div class="fw-bold text-dark mb-1">${item.designation || 'Designation Unspecified'}</div>
                                                <div class="text-muted text-truncate px-2" style="max-width: 220px;">${item.current_company || 'Company Unspecified'}</div>
                                            </div>
                                            <div class="w-100 border-top pt-3 mt-auto">
                                                <div class="row g-2 text-start text-muted" style="font-size: 0.8rem;">
                                                    <div class="col-12 text-truncate"><span class="info-label">Dept: </span><span class="info-value text-dark">${item.department || 'N/A'}</span></div>
                                                    <div class="col-6"><span class="info-label">Batch: </span><span class="info-value text-dark">${item.batch || 'N/A'}</span></div>
                                                    <div class="col-6 text-end"><span class="info-label">Grad: </span><span class="info-value text-dark">${item.graduation_year || 'N/A'}</span></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-0 p-4 pt-0">
                                            <a href="/alumni/${item.id}" class="btn btn-outline-primary w-100 py-2 fw-semibold" style="border-radius: 10px;">View Profile</a>
                                        </div>
                                    </article>
                                </div>
                            `;
                        });
                        cardsHtml += '</div>';

                        resultsWrapper.innerHTML = cardsHtml;
                    } catch (error) {
                        // Error handling state
                        resultsWrapper.innerHTML = `
                            <div class="alert alert-danger text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                                <h5 class="fw-bold mb-2 text-dark">Unable to load results.</h5>
                                <p class="text-muted mb-0 small">Please try again.</p>
                            </div>
                        `;
                    }
                }, 400);

                searchInput.addEventListener('input', performLiveSearch);
            }
        });
    </script>
</x-app-layout>
