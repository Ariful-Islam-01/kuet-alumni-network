{{-- Professional Profile Edit Form View --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fs-4 fw-bold text-dark mb-0">
                    {{ __('Edit Professional Profile') }}
                </h1>
                <p class="text-muted small mb-0">{{ __('Update your personal, academic, career, and social information.') }}</p>
            </div>
            <a href="{{ route('profile.show') }}" class="btn btn-outline-brand btn-sm fw-semibold px-3 py-2">
                &larr; {{ __('Cancel & Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
                    {{-- Edit Header Banner --}}
                    <div class="p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                        <div class="row align-items-center g-3">
                            <div class="col-auto">
                                <img src="{{ $profile->profile_photo_url }}" alt="{{ $user->name }}" style="width: 75px; height: 75px; object-fit: cover; border-radius: 50%; border: 3px solid rgba(255,255,255,0.2);">
                            </div>
                            <div class="col">
                                <h3 class="h4 fw-bold text-white mb-1">{{ __('Update Professional Info') }}</h3>
                                <p class="text-white-50 mb-0 small">
                                    {{ __('Fill in your professional, academic, and social link details.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Edit Form --}}
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="card-body p-4 p-md-5">
                        @csrf
                        @method('PATCH')

                        {{-- Profile Photo Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Profile Photo') }}</h4>
                            <div class="row align-items-center g-3">
                                <div class="col-auto">
                                    <img src="{{ $profile->profile_photo_url }}" alt="{{ $user->name }}" id="photo_preview" style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%; border: 2px solid #e2e8f0;">
                                </div>
                                <div class="col">
                                    <label for="profile_photo" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Choose New Photo') }}</label>
                                    <input type="file" id="profile_photo" name="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror" accept="image/*" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;">
                                    <div class="form-text text-muted mt-2 small">
                                        {{ __('Supported formats: JPG, JPEG, PNG, WEBP. Max size: 2MB.') }}
                                    </div>
                                    @error('profile_photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Biography Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Autobiography') }}</h4>
                            <div class="mb-3">
                                <label for="bio" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Short Bio') }}</label>
                                <textarea id="bio" name="bio" class="form-control @error('bio') is-invalid @enderror" rows="4" style="border-radius: 8px; border: 1.5px solid #e2e8f0;" placeholder="{{ __('Tell the community about yourself, your goals, and your achievements...') }}">{{ old('bio', $profile->bio) }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Academic Info Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Academic Details') }}</h4>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="department" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Department') }}</label>
                                    <input type="text" id="department" name="department" value="{{ old('department', $profile->department) }}" class="form-control @error('department') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., Computer Science & Engineering') }}">
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-3">
                                    <label for="batch" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Batch') }}</label>
                                    <input type="text" id="batch" name="batch" value="{{ old('batch', $profile->batch) }}" class="form-control @error('batch') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., 2k16') }}">
                                    @error('batch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-3">
                                    <label for="graduation_year" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Graduation Year') }}</label>
                                    <input type="number" id="graduation_year" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}" class="form-control @error('graduation_year') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., 2021') }}" min="1900" max="2100">
                                    @error('graduation_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Career & Contact Details --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Career & Contact Details') }}</h4>
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="company" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Company / Organization') }}</label>
                                    <input type="text" id="company" name="company" value="{{ old('company', $profile->company) }}" class="form-control @error('company') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., Google LLC') }}">
                                    @error('company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="designation" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Designation') }}</label>
                                    <input type="text" id="designation" name="designation" value="{{ old('designation', $profile->designation) }}" class="form-control @error('designation') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., Software Engineer') }}">
                                    @error('designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="phone" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Phone Number') }}</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control @error('phone') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., +88017xxxxxxxx') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Physical Address Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Geographical Address') }}</h4>
                            <div class="mb-3">
                                <label for="address" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Address Details') }}</label>
                                <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="3" style="border-radius: 8px; border: 1.5px solid #e2e8f0;" placeholder="{{ __('Enter your full address details...') }}">{{ old('address', $profile->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Skills Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Professional Skills') }}</h4>
                            <div class="mb-3">
                                <label for="skills" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('Skills (Comma Separated)') }}</label>
                                <input type="text" id="skills" name="skills" value="{{ old('skills', $profile->skills) }}" class="form-control @error('skills') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="{{ __('e.g., Laravel, React, MySQL, AWS, Docker') }}">
                                <div class="form-text text-muted mt-2 small">
                                    {{ __('Separate individual skill tags with commas (e.g. PHP, Laravel, Bootstrap).') }}
                                </div>
                                @error('skills')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Social Links Section --}}
                        <div class="mb-5">
                            <h4 class="fs-6 fw-bold text-dark text-uppercase border-bottom pb-2 mb-3" style="letter-spacing: 0.5px;">{{ __('Social Media Links') }}</h4>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="linkedin_url" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('LinkedIn Profile URL') }}</label>
                                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" class="form-control @error('linkedin_url') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="https://linkedin.com/in/username">
                                    @error('linkedin_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="github_url" class="form-label text-secondary fw-semibold small text-uppercase">{{ __('GitHub Profile URL') }}</label>
                                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}" class="form-control @error('github_url') is-invalid @enderror" style="border-radius: 8px; border: 1.5px solid #e2e8f0; padding: 10px 14px;" placeholder="https://github.com/username">
                                    @error('github_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                            <a href="{{ route('profile.show') }}" class="btn btn-light border text-secondary fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-brand fw-semibold px-4 py-2" style="border-radius: 8px;">
                                {{ __('Save Changes') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
