{{-- Register View --}}
<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="text-white fw-bold mb-1">{{ __('Create Account') }}</h3>
        <p class="text-secondary small">{{ __('Join the KUET Alumni & Student Network') }}</p>
    </div>

    {{-- Validation Errors alert block --}}
    @if ($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger-custom mb-4 small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Account Type (Role Selection) --}}
        <div class="mb-3">
            <label for="role" class="form-label-custom">{{ __('Account Type') }}</label>
            <select id="role" name="role" class="form-select form-control-custom @error('role') is-invalid @enderror" required style="cursor: pointer;">
                <option value="student" {{ old('role', 'student') === 'student' ? 'selected' : '' }}>{{ __('Current Student') }}</option>
                <option value="alumni" {{ old('role') === 'alumni' ? 'selected' : '' }}>{{ __('KUET Alumni') }}</option>
            </select>
            @error('role')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Name input group --}}
        <div class="mb-3">
            <label for="name" class="form-label-custom">{{ __('Full Name') }}</label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   class="form-control form-control-custom @error('name') is-invalid @enderror" 
                   placeholder="e.g., Tanvir Ahmed"
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email Address input group --}}
        <div class="mb-3">
            <label for="email" class="form-label-custom">{{ __('Email Address') }}</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="form-control form-control-custom @error('email') is-invalid @enderror" 
                   placeholder="name@kuet.ac.bd"
                   required 
                   autocomplete="username">
            @error('email')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password input group --}}
        <div class="mb-3">
            <label for="password" class="form-label-custom">{{ __('Password') }}</label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   class="form-control form-control-custom @error('password') is-invalid @enderror" 
                   placeholder="••••••••"
                   required 
                   autocomplete="new-password">
            @error('password')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password input group --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label-custom">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   class="form-control form-control-custom @error('password_confirmation') is-invalid @enderror" 
                   placeholder="••••••••"
                   required 
                   autocomplete="new-password">
            @error('password_confirmation')
                <div class="text-danger-custom mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit Action --}}
        <button type="submit" class="btn btn-custom w-100 py-2.5 mb-3">
            {{ __('Register Account') }}
        </button>

        <div class="text-center pt-2 border-top border-secondary border-opacity-20">
            <p class="text-secondary small mb-0">
                {{ __('Already registered?') }}
                <a class="link-custom fw-semibold ms-1" href="{{ route('login') }}">
                    {{ __('Sign In') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
