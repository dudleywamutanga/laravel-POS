<x-guest-layout>
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div id="error-msg"></div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <input id="username" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Email" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        @if (Route::has('password.request'))
            <div class="text-center mt-3">
                <a class="small" href="{{ route('password.request') }}">Forgot your password?</a>
            </div>
        @endif

        <p class="text-center mt-3 mb-0">
            Not registered? <a href="{{ route('register') }}">Create an account</a>
        </p>
    </form>
</x-guest-layout>