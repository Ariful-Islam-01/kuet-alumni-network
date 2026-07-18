{{-- Edit Job Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Edit Job Listing') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Update details for ') . $job->title }}</p>
            </div>
            <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row g-4 justify-content-center">
            
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-3">{{ __('Edit Opportunity Details') }}</h2>

                    <form action="{{ route('jobs.update', $job) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $job->title) }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Company --}}
                        <div class="mb-4">
                            <label for="company" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Company Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company', $job->company) }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                            @error('company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- Location --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="location" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Location') }}</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $job->location) }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Application Deadline --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="application_deadline" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Application Deadline') }}</label>
                                <input type="date" name="application_deadline" id="application_deadline" class="form-control @error('application_deadline') is-invalid @enderror" value="{{ old('application_deadline', $job->application_deadline ? $job->application_deadline->format('Y-m-d') : '') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                @error('application_deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Employment Type --}}
                            <div class="col-12 col-md-4 mb-4">
                                <label for="employment_type" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Employment Type') }} <span class="text-danger">*</span></label>
                                <select name="employment_type" id="employment_type" class="form-select @error('employment_type') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                                    <option value="Full-time" {{ old('employment_type', $job->employment_type) == 'Full-time' ? 'selected' : '' }}>{{ __('Full-time') }}</option>
                                    <option value="Part-time" {{ old('employment_type', $job->employment_type) == 'Part-time' ? 'selected' : '' }}>{{ __('Part-time') }}</option>
                                    <option value="Internship" {{ old('employment_type', $job->employment_type) == 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                                    <option value="Contract" {{ old('employment_type', $job->employment_type) == 'Contract' ? 'selected' : '' }}>{{ __('Contract') }}</option>
                                    <option value="Temporary" {{ old('employment_type', $job->employment_type) == 'Temporary' ? 'selected' : '' }}>{{ __('Temporary') }}</option>
                                </select>
                                @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Job Type --}}
                            <div class="col-12 col-md-4 mb-4">
                                <label for="job_type" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Type') }} <span class="text-danger">*</span></label>
                                <select name="job_type" id="job_type" class="form-select @error('job_type') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                                    <option value="On-site" {{ old('job_type', $job->job_type) == 'On-site' ? 'selected' : '' }}>{{ __('On-site') }}</option>
                                    <option value="Remote" {{ old('job_type', $job->job_type) == 'Remote' ? 'selected' : '' }}>{{ __('Remote') }}</option>
                                    <option value="Hybrid" {{ old('job_type', $job->job_type) == 'Hybrid' ? 'selected' : '' }}>{{ __('Hybrid') }}</option>
                                </select>
                                @error('job_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-12 col-md-4 mb-4">
                                <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                                    <option value="Open" {{ old('status', $job->status) == 'Open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                                    <option value="Closed" {{ old('status', $job->status) == 'Closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Description') }} <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0;" required>{{ old('description', $job->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Requirements --}}
                        <div class="mb-4">
                            <label for="requirements" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Requirements') }}</label>
                            <textarea name="requirements" id="requirements" rows="4" class="form-control @error('requirements') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0;">{{ old('requirements', $job->requirements) }}</textarea>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-light border fw-semibold px-4 py-2 text-secondary" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Update Job Posting') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
