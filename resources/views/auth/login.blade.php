<x-guest-layout>
    
    <style>
        .bg-gradient-custom {
            background: linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%);
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .btn-custom {
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.3), 0 4px 6px -2px rgba(13, 110, 253, 0.15);
        }
        .rounded-custom {
            border-radius: 1.5rem;
        }
    </style>

    <div class="bg-gradient-custom min-vh-100 d-flex flex-column justify-content-center align-items-center py-5 px-3">

        <div class="mb-4 hover-scale">
            <x-authentication-card-logo />
        </div>

        <div class="card border-0 shadow-lg rounded-custom w-100 p-4 p-md-5" style="max-width: 450px;">
            
            <div class="text-center mb-4">
                <h3 class="fw-bolder text-dark mb-1">Welcome Back!</h3>
                <p class="text-muted small">သင့်အကောင့်သို့ ဝင်ရောက်ရန် အောက်ပါအချက်အလက်များကို ဖြည့်ပါ</p>
            </div>

            <x-validation-errors class="mb-4 text-danger small" />

            @session('status')
                <div class="alert alert-success py-2 text-center small mb-4" role="alert">
                    {{ $value }}
                </div>
            @endsession

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-bold text-secondary small">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control form-control-lg rounded-3 fs-6" placeholder="admin@example.com">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold text-secondary small">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" class="form-control form-control-lg rounded-3 fs-6" placeholder="••••••••">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label text-muted small" for="remember_me" style="cursor: pointer;">
                            Remember me
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-primary text-decoration-none fw-semibold small custom-link">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <div class="d-grid mt-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold fs-6 btn-custom py-3">
                        Log in
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</x-guest-layout>