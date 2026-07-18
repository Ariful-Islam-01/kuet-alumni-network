{{-- Create Job Page (Blade Section) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Post a New Job') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Create a new career opportunity for KUET alumni and students.') }}</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row g-4 justify-content-center">
            
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5">
                    <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-3">{{ __('Opportunity Details') }}</h2>

                    <form action="{{ route('jobs.store') }}" method="POST">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Title') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="{{ __('e.g., Senior Software Engineer') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Company --}}
                        <div class="mb-4">
                            <label for="company" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Company Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company') }}" placeholder="{{ __('e.g., Google LLC / Walton') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                            @error('company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            {{-- Location --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="location" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Location') }}</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="{{ __('e.g., Dhaka / Remote') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Application Deadline --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="application_deadline" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Application Deadline') }}</label>
                                <input type="date" name="application_deadline" id="application_deadline" class="form-control @error('application_deadline') is-invalid @enderror" value="{{ old('application_deadline') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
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
                                    <option value="">{{ __('Select') }}</option>
                                    <option value="Full-time" {{ old('employment_type') == 'Full-time' ? 'selected' : '' }}>{{ __('Full-time') }}</option>
                                    <option value="Part-time" {{ old('employment_type') == 'Part-time' ? 'selected' : '' }}>{{ __('Part-time') }}</option>
                                    <option value="Internship" {{ old('employment_type') == 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                                    <option value="Contract" {{ old('employment_type') == 'Contract' ? 'selected' : '' }}>{{ __('Contract') }}</option>
                                    <option value="Temporary" {{ old('employment_type') == 'Temporary' ? 'selected' : '' }}>{{ __('Temporary') }}</option>
                                </select>
                                @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Job Type --}}
                            <div class="col-12 col-md-4 mb-4">
                                <label for="job_type" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Type') }} <span class="text-danger">*</span></label>
                                <select name="job_type" id="job_type" class="form-select @error('job_type') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                                    <option value="">{{ __('Select') }}</option>
                                    <option value="On-site" {{ old('job_type') == 'On-site' ? 'selected' : '' }}>{{ __('On-site') }}</option>
                                    <option value="Remote" {{ old('job_type') == 'Remote' ? 'selected' : '' }}>{{ __('Remote') }}</option>
                                    <option value="Hybrid" {{ old('job_type') == 'Hybrid' ? 'selected' : '' }}>{{ __('Hybrid') }}</option>
                                </select>
                                @error('job_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-12 col-md-4 mb-4">
                                <label for="status" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Status') }} <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" required>
                                    <option value="Open" {{ old('status', 'Open') == 'Open' ? 'selected' : '' }}>{{ __('Open') }}</option>
                                    <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>{{ __('Closed') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Description') }} <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="{{ __('Provide a detailed description of the role, expectations, and day-to-day responsibilities...') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0;" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Requirements --}}
                        <div class="mb-4">
                            <label for="requirements" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Job Requirements') }}</label>
                            <textarea name="requirements" id="requirements" rows="4" class="form-control @error('requirements') is-invalid @enderror" placeholder="{{ __('List necessary skills, qualifications, degree requirements, or experience levels...') }}" style="border-radius: 8px; border: 1.5px solid #e2e8f0;">{{ old('requirements') }}</textarea>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                            <a href="{{ route('jobs.index') }}" class="btn btn-light border fw-semibold px-4 py-2 text-secondary" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Publish Job Posting') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar Tips (from Stitch UI design) --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                        <svg width="20" height="20" fill="none" stroke="#16a34a" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        {{ __('Job Posting Tips') }}
                    </h5>
                    <ol class="ps-3 text-secondary small mb-0 d-flex flex-column gap-3" style="line-height: 1.6;">
                        <li><strong>{{ __('Clear Title:') }}</strong> {{ __('Be specific about technical requirements to attract qualified engineers.') }}</li>
                        <li><strong>{{ __('Highlight Growth:') }}</strong> {{ __('Alumni value career progression and learning opportunities.') }}</li>
                        <li><strong>{{ __('Target Majors:') }}</strong> {{ __('Mention if looking for CSE, EEE, ME, or CE majors specifically.') }}</li>
                        <li><strong>{{ __('Flexibility:') }}</strong> {{ __('Specify Remote or Hybrid options clearly for a global reach.') }}</li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
