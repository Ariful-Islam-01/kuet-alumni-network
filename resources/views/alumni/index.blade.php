{{-- Alumni Directory Index View (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-1">
                    {{ __('Alumni Directory') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Connect and network with verified Khulna University of Engineering & Technology graduates worldwide.') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        {{-- Advanced Search & Filtering Section --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <form action="{{ route('alumni.index') }}" method="GET" class="row g-3" role="search" aria-label="{{ __('Filter Alumni') }}">
                {{-- Search Keywords Input --}}
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Search Keywords') }}</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control @error('search') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('Name, skills, company...') }}" aria-label="{{ __('Search Keywords') }}">
                    @error('search')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Department Filter --}}
                <div class="col-12 col-sm-6 col-md-2">
                    <label for="department" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Department') }}</label>
                    <select name="department" id="department" class="form-select @error('department') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" aria-label="{{ __('Filter by Department') }}">
                        <option value="">{{ __('All Departments') }}</option>
                        @foreach(['CSE', 'EEE', 'ME', 'CE', 'ECE', 'ETE', 'LE', 'BME', 'GCE', 'MSE', 'BECM', 'UERP', 'IAPE'] as $dept)
                            <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Batch Filter --}}
                <div class="col-12 col-sm-6 col-md-2">
                    <label for="batch" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Batch') }}</label>
                    <input type="text" name="batch" id="batch" value="{{ request('batch') }}" class="form-control @error('batch') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g. 2K18') }}" aria-label="{{ __('Filter by Batch') }}">
                    @error('batch')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Graduation Year Filter --}}
                <div class="col-12 col-sm-6 col-md-2">
                    <label for="graduation_year" class="form-label text-secondary fw-semibold small text-uppercase" style="letter-spacing: 0.5px;">{{ __('Grad Year') }}</label>
                    <input type="number" name="graduation_year" id="graduation_year" value="{{ request('graduation_year') }}" min="1970" max="{{ date('Y') }}" class="form-control @error('graduation_year') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g. 2022') }}" aria-label="{{ __('Filter by Graduation Year') }}">
                    @error('graduation_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Action Buttons --}}
                <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold" style="border-radius: 8px;">
                        {{ __('Search') }}
                    </button>
                    @if(request()->anyFilled(['search', 'department', 'batch', 'graduation_year']))
                        <a href="{{ route('alumni.index') }}" class="btn btn-light border py-2 px-3 fw-semibold text-secondary" style="border-radius: 8px;" title="{{ __('Reset Filters') }}">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Results Wrapper for Dynamic Fetch Updates --}}
        <div id="alumni-results-wrapper">

            {{-- Empty Alumni Directory Check --}}
            @if($alumni->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                    <div class="stat-icon mx-auto mb-3" style="width: 56px; height: 56px; background: #f0fdf4; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    @if(request()->anyFilled(['search', 'department', 'batch', 'graduation_year']))
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No alumni match your search criteria.') }}</h2>
                    @else
                        <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No verified alumni found.') }}</h2>
                    @endif
                    <p class="text-muted mb-0 small">{{ __('Try clearing your filters or searching with different keywords.') }}</p>
                </div>
            @else
                {{-- Alumni Grid --}}
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
                    @foreach ($alumni as $user)
                        <div class="col">
                            <article class="card card-hover border-0 shadow-sm rounded-4 bg-white h-100 d-flex flex-column">
                                <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                                    {{-- Avatar --}}
                                    <div class="mb-3">
                                        @if($user->profile?->photo)
                                            <img src="{{ Storage::disk('public')->url($user->profile->photo) }}" alt="{{ $user->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 3px solid #f1f5f9;">
                                        @else
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-brand fw-bold fs-4" style="width: 80px; height: 80px; background: #f0fdf4; border: 3px solid #e2e8f0;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Name & Verification Badge --}}
                                    <h3 class="h6 fw-bold text-dark mb-1">{{ $user->name }}</h3>
                                    <div class="mb-2">
                                        <span class="badge badge-green rounded-pill px-3 py-1 small">
                                            {{ __('Verified') }}
                                        </span>
                                    </div>

                                    {{-- Career Info --}}
                                    <div class="mb-3 text-secondary small">
                                        <div class="fw-bold text-dark mb-0.5">{{ $user->profile?->designation ?: __('Designation Unspecified') }}</div>
                                        <div class="text-muted text-truncate px-2" style="max-width: 200px;">{{ $user->profile?->company ?: __('Company Unspecified') }}</div>
                                    </div>

                                    {{-- Academic Details --}}
                                    <div class="w-100 border-top pt-3 mt-auto">
                                        <div class="row g-1 text-start text-muted small">
                                            <div class="col-12 text-truncate">
                                                <span class="fw-semibold text-secondary">{{ __('Dept:') }}</span>
                                                <span class="text-dark">{{ $user->profile?->department ?: __('N/A') }}</span>
                                            </div>
                                            <div class="col-6">
                                                <span class="fw-semibold text-secondary">{{ __('Batch:') }}</span>
                                                <span class="text-dark">{{ $user->profile?->batch ?: __('N/A') }}</span>
                                            </div>
                                            <div class="col-6 text-end">
                                                <span class="fw-semibold text-secondary">{{ __('Grad:') }}</span>
                                                <span class="text-dark">{{ $user->profile?->graduation_year ?: __('N/A') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Card Footer Action --}}
                                <div class="card-footer bg-white border-0 p-4 pt-0">
                                    <a href="{{ route('alumni.show', $user) }}" class="btn btn-outline-brand w-100 py-2 fw-semibold" style="border-radius: 8px;">
                                        {{ __('View Profile') }}
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($alumni->hasPages())
                    <nav class="d-flex justify-content-center" aria-label="{{ __('Alumni Directory Pagination') }}">
                        {{ $alumni->links() }}
                    </nav>
                @endif
            @endif
        </div>
    </div>

    {{-- Native Fetch API Live Search Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function debounce(func, wait = 400) {
                let timeout;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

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

                    resultsWrapper.innerHTML = `
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                            <div class="spinner-border text-brand mb-3" role="status"></div>
                            <h5 class="fw-bold text-dark mb-0">Searching alumni directory...</h5>
                        </div>
                    `;

                    try {
                        const res = await fetchApi("{{ url('/api/alumni') }}");
                        const alumniList = Array.isArray(res) ? res : (res.data || []);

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
                            resultsWrapper.innerHTML = `
                                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
                                    <h5 class="fw-bold mb-2 text-dark">No matching results found.</h5>
                                    <p class="text-muted mb-0 small">Try adjusting your search keywords.</p>
                                </div>
                            `;
                            return;
                        }

                        let cardsHtml = '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">';
                        filtered.forEach(item => {
                            cardsHtml += `
                                <div class="col">
                                    <article class="card card-hover border-0 shadow-sm rounded-4 bg-white h-100 d-flex flex-column">
                                        <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                                            <div class="mb-3">
                                                <img src="${item.photo || '/images/default-avatar.png'}" alt="${item.name}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 3px solid #f1f5f9;">
                                            </div>
                                            <h3 class="h6 fw-bold text-dark mb-1">${item.name}</h3>
                                            <div class="mb-2">
                                                <span class="badge badge-green rounded-pill px-3 py-1 small">Verified</span>
                                            </div>
                                            <div class="mb-3 text-secondary small">
                                                <div class="fw-bold text-dark mb-0.5">${item.designation || 'Designation Unspecified'}</div>
                                                <div class="text-muted text-truncate px-2" style="max-width: 200px;">${item.current_company || 'Company Unspecified'}</div>
                                            </div>
                                            <div class="w-100 border-top pt-3 mt-auto">
                                                <div class="row g-1 text-start text-muted small">
                                                    <div class="col-12 text-truncate"><span class="fw-semibold text-secondary">Dept: </span><span class="text-dark">${item.department || 'N/A'}</span></div>
                                                    <div class="col-6"><span class="fw-semibold text-secondary">Batch: </span><span class="text-dark">${item.batch || 'N/A'}</span></div>
                                                    <div class="col-6 text-end"><span class="fw-semibold text-secondary">Grad: </span><span class="text-dark">${item.graduation_year || 'N/A'}</span></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-0 p-4 pt-0">
                                            <a href="/alumni/${item.id}" class="btn btn-outline-brand w-100 py-2 fw-semibold" style="border-radius: 8px;">View Profile</a>
                                        </div>
                                    </article>
                                </div>
                            `;
                        });
                        cardsHtml += '</div>';

                        resultsWrapper.innerHTML = cardsHtml;
                    } catch (error) {
                        resultsWrapper.innerHTML = `
                            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white" role="alert">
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
