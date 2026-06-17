{{-- Professional Profile Edit Form View --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="fs-4 fw-bold text-dark mb-0">
            {{ __('Edit Professional Profile') }}
        </h2>
    </x-slot>

    {{-- Custom Page Styles --}}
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
        }
        .profile-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #ffffff;
            padding: 30px;
        }
        .profile-avatar {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            background-color: #ffffff;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e1b4b;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 8px;
            margin-bottom: 25px;
        }
        .form-label-custom {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .form-control-custom {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.95rem;
            color: #1e293b;
            transition: all 0.2s ease;
        }
        .form-control-custom:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
        .form-control-custom.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }
        .invalid-feedback-custom {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 4px;
            font-weight: 500;
        }
        .btn-custom-save {
            background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px 28px;
            transition: all 0.2s ease;
        }
        .btn-custom-save:hover {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            color: #ffffff;
        }
        .btn-custom-cancel {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px 28px;
            transition: all 0.2s ease;
        }
        .btn-custom-cancel:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }
    </style>

    <div class="container py-5">
        <div class="profile-container">

            <div class="profile-card">
                {{-- Edit Header Banner --}}
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <img src="{{ $profile->profile_photo_url }}" alt="{{ $user->name }}" class="profile-avatar">
                        </div>
                        <div class="col">
                            <h3 class="mb-1 fw-bold text-white">{{ __('Update Professional Info') }}</h3>
                            <p class="mb-0 text-indigo-200" style="color: #c7d2fe; font-size: 0.9rem;">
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
                        <h4 class="section-title">{{ __('Profile Photo') }}</h4>
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <img src="{{ $profile->profile_photo_url }}" alt="{{ $user->name }}" class="profile-avatar" id="photo_preview">
                            </div>
                            <div class="col">
                                <label for="profile_photo" class="form-label form-label-custom">{{ __('Choose New Photo') }}</label>
                                <input type="file" id="profile_photo" name="profile_photo" class="form-control form-control-custom @error('profile_photo') is-invalid @enderror" accept="image/*">
                                <div class="form-text text-muted mt-2" style="font-size: 0.8rem;">
                                    {{ __('Supported formats: JPG, JPEG, PNG, WEBP. Max size: 2MB.') }}
                                </div>
                                @error('profile_photo')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Biography Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Autobiography') }}</h4>
                        <div class="mb-3">
                            <label for="bio" class="form-label form-label-custom">{{ __('Short Bio') }}</label>
                            <textarea id="bio" name="bio" class="form-control form-control-custom @error('bio') is-invalid @enderror" rows="4" placeholder="{{ __('Tell the community about yourself, your goals, and your achievements...') }}">{{ old('bio', $profile->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Academic Info Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Academic details') }}</h4>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="department" class="form-label form-label-custom">{{ __('Department') }}</label>
                                <input type="text" id="department" name="department" value="{{ old('department', $profile->department) }}" class="form-control form-control-custom @error('department') is-invalid @enderror" placeholder="{{ __('e.g., Computer Science & Engineering') }}">
                                @error('department')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3 mb-3">
                                <label for="batch" class="form-label form-label-custom">{{ __('Batch') }}</label>
                                <input type="text" id="batch" name="batch" value="{{ old('batch', $profile->batch) }}" class="form-control form-control-custom @error('batch') is-invalid @enderror" placeholder="{{ __('e.g., 2k16') }}">
                                @error('batch')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-3 mb-3">
                                <label for="graduation_year" class="form-label form-label-custom">{{ __('Graduation Year') }}</label>
                                <input type="number" id="graduation_year" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}" class="form-control form-control-custom @error('graduation_year') is-invalid @enderror" placeholder="{{ __('e.g., 2021') }}" min="1900" max="2100">
                                @error('graduation_year')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Career & Contact Details --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Career & Contact Details') }}</h4>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="company" class="form-label form-label-custom">{{ __('Company / Organization') }}</label>
                                <input type="text" id="company" name="company" value="{{ old('company', $profile->company) }}" class="form-control form-control-custom @error('company') is-invalid @enderror" placeholder="{{ __('e.g., Google LLC') }}">
                                @error('company')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label for="designation" class="form-label form-label-custom">{{ __('Designation') }}</label>
                                <input type="text" id="designation" name="designation" value="{{ old('designation', $profile->designation) }}" class="form-control form-control-custom @error('designation') is-invalid @enderror" placeholder="{{ __('e.g., Software Engineer') }}">
                                @error('designation')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="phone" class="form-label form-label-custom">{{ __('Phone Number') }}</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control form-control-custom @error('phone') is-invalid @enderror" placeholder="{{ __('e.g., +88017xxxxxxxx') }}">
                                @error('phone')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Physical Address Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Geographical Address') }}</h4>
                        <div class="mb-3">
                            <label for="address" class="form-label form-label-custom">{{ __('Address Details') }}</label>
                            <textarea id="address" name="address" class="form-control form-control-custom @error('address') is-invalid @enderror" rows="3" placeholder="{{ __('Enter your full street or residential address...') }}">{{ old('address', $profile->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Skills Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Professional Skills') }}</h4>
                        <div class="mb-3">
                            <label for="skills" class="form-label form-label-custom">{{ __('Skills (Comma Separated)') }}</label>
                            <input type="text" id="skills" name="skills" value="{{ old('skills', $profile->skills) }}" class="form-control form-control-custom @error('skills') is-invalid @enderror" placeholder="{{ __('e.g., Laravel, React, MySQL, AWS, Docker') }}">
                            <div class="form-text text-muted mt-2" style="font-size: 0.8rem;">
                                {{ __('Separate individual skill tags with commas (e.g. PHP, Laravel, Bootstrap).') }}
                            </div>
                            @error('skills')
                                <div class="invalid-feedback-custom">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Social Links Section --}}
                    <div class="mb-5">
                        <h4 class="section-title">{{ __('Social Media Links') }}</h4>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="linkedin_url" class="form-label form-label-custom">{{ __('LinkedIn Profile URL') }}</label>
                                <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" class="form-control form-control-custom @error('linkedin_url') is-invalid @enderror" placeholder="https://linkedin.com/in/username">
                                @error('linkedin_url')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label for="github_url" class="form-label form-label-custom">{{ __('GitHub Profile URL') }}</label>
                                <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}" class="form-control form-control-custom @error('github_url') is-invalid @enderror" placeholder="https://github.com/username">
                                @error('github_url')
                                    <div class="invalid-feedback-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top" style="border-top: 1px solid #e2e8f0 !important;">
                        <a href="{{ route('profile.show') }}" class="btn btn-custom-cancel text-decoration-none d-inline-flex align-items-center justify-content-center">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-custom-save d-inline-flex align-items-center justify-content-center">
                            {{ __('Save Changes') }}
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
