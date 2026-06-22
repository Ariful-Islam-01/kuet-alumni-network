{{-- Job Applicants Management Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Job Applicants') }}
                </h1>
                <p class="text-secondary mb-0 small">
                    {{ __('For posting: ') }}<strong class="text-dark">{{ $job->title }}</strong> &bull; {{ $job->company }}
                </p>
            </div>
            <a href="{{ route('jobs.my-jobs') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2" style="border-radius: 8px;" title="{{ __('Back to My Job postings') }}">
                {{ __('Back to My Posts') }}
            </a>
        </div>
    </x-slot>

    {{-- Styling --}}
    <style>
        .applicants-container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .table-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }
        .cover-letter-preview {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.88rem;
            white-space: pre-wrap;
        }
        .badge-status-pending {
            background-color: #fef3c7;
            color: #d97706;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-status-shortlisted {
            background-color: #d1fae5;
            color: #065f46;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
    </style>

    <div class="container py-5">
        <div class="applicants-container">

            {{-- Notifications Banner --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Empty Applicants Check --}}
            @if ($applications->isEmpty())
                <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4" role="alert">
                    <svg class="text-info mb-3" width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h2 class="h5 fw-bold mb-2 text-dark">{{ __('No applicants yet.') }}</h2>
                    <p class="text-muted mb-0 small">{{ __('When students apply for this job posting, they will appear here.') }}</p>
                </div>
            @else
                {{-- Table list --}}
                <div class="table-card p-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-secondary text-uppercase fw-semibold" style="font-size: 0.75rem;">
                                <tr>
                                    <th class="ps-4 py-3">{{ __('Student Info') }}</th>
                                    <th class="py-3">{{ __('Applied Date') }}</th>
                                    <th class="py-3">{{ __('Resume') }}</th>
                                    <th class="py-3">{{ __('Cover Letter') }}</th>
                                    <th class="py-3">{{ __('Status Management') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $application)
                                    @php
                                        // Display application status: Pending, Shortlisted, Rejected.
                                        $statusMapping = [
                                            'applied' => 'Pending',
                                            'Pending' => 'Pending',
                                            'Shortlisted' => 'Shortlisted',
                                            'Rejected' => 'Rejected',
                                        ];
                                        $displayStatus = $statusMapping[$application->status] ?? 'Pending';
                                    @endphp
                                    <tr>
                                        {{-- Student name, department, batch --}}
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark">{{ $application->student?->name ?: __('Unknown Student') }}</div>
                                            <div class="text-secondary small">
                                                {{ $application->student?->profile?->department ?: __('Dept. Unspecified') }} 
                                                &bull; 
                                                {{ __('Batch ') }}{{ $application->student?->profile?->batch ?: __('N/A') }}
                                            </div>
                                        </td>
                                        
                                        {{-- Applied Date --}}
                                        <td class="py-3 text-secondary">
                                            {{ $application->created_at->format('M d, Y') }}
                                        </td>
                                        
                                        {{-- Resume Download --}}
                                        <td class="py-3">
                                            @if($application->resume_path)
                                                <a href="{{ Storage::disk('public')->url($application->resume_path) }}" target="_blank" download class="btn btn-outline-primary btn-sm px-3 d-inline-flex align-items-center gap-1" style="border-radius: 6px;">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                    </svg>
                                                    {{ __('Download') }}
                                                </a>
                                            @else
                                                <span class="text-muted small">{{ __('No File') }}</span>
                                            @endif
                                        </td>
                                        
                                        {{-- Cover Letter preview toggle --}}
                                        <td class="py-3">
                                            <button class="btn btn-link btn-sm text-decoration-none text-primary p-0" type="button" data-bs-toggle="collapse" data-bs-target="#coverLetter-{{ $application->id }}" aria-expanded="false" aria-controls="coverLetter-{{ $application->id }}">
                                                {{ __('Show/Hide Letter') }}
                                            </button>
                                        </td>

                                        {{-- Status updates --}}
                                        <td class="py-3 pe-4">
                                            <div class="d-flex flex-column gap-2 align-items-start">
                                                {{-- Display badge --}}
                                                <div>
                                                    @if($displayStatus === 'Shortlisted')
                                                        <span class="badge-status-shortlisted">{{ __('Shortlisted') }}</span>
                                                    @elseif($displayStatus === 'Rejected')
                                                        <span class="badge-status-rejected">{{ __('Rejected') }}</span>
                                                    @else
                                                        <span class="badge-status-pending">{{ __('Pending') }}</span>
                                                    @endif
                                                </div>

                                                {{-- Inline quick update form --}}
                                                <form action="{{ route('applications.status.update', $application) }}" method="POST" class="d-flex gap-1 align-items-center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="form-select form-select-sm" style="border-radius: 6px; width: 120px;" required>
                                                        <option value="Pending" {{ in_array($application->status, ['applied', 'Pending']) ? 'selected' : '' }}>Pending</option>
                                                        <option value="Shortlisted" {{ $application->status === 'Shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                                        <option value="Rejected" {{ $application->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-dark btn-sm fw-semibold" style="border-radius: 6px;" title="{{ __('Update application status') }}">
                                                        {{ __('Set') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Expanded cover letter row --}}
                                    <tr class="collapse" id="coverLetter-{{ $application->id }}" style="background-color: #fafbfc;">
                                        <td colspan="5" class="px-4 py-3">
                                            <div class="p-3 bg-white rounded-3 border" style="max-height: 250px; overflow-y: auto;">
                                                <div class="fw-bold text-dark small mb-2">{{ __('Cover Letter text:') }}</div>
                                                <p class="text-secondary small mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $application->cover_letter }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination Links --}}
                @if ($applications->hasPages())
                    <nav class="d-flex justify-content-center mt-4" aria-label="{{ __('Applicants Pagination') }}">
                        {{ $applications->links() }}
                    </nav>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
