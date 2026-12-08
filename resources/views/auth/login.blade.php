
<x-guest-layout>

    <!-- Header Kedai -->
    <div style="display:flex; align-items:center; gap:14px; padding-bottom:20px; border-bottom:1px solid #EAE4DB; margin-bottom:24px;">

        <img src="{{ asset('storage/galleries/logo-senja.jpg') }}"
             alt="Logo Senja Coffee View"
             style="width:54px; height:54px; min-width:54px; border-radius:50%; object-fit:cover; border:1px solid #E5DED4;">

        <div>
            <p style="font-size:10px; font-weight:700; letter-spacing:1.5px; color:#96704E; margin:0 0 5px;">
                PANEL PENGELOLA
            </p>

            <h1 style="font-size:19px; font-weight:700; color:#302820; margin:0;">
                Senja Coffee View
            </h1>

            <p style="font-size:12px; color:#887E72; margin:5px 0 0;">
                Kudus, Jawa Tengah
            </p>
        </div>

    </div>

    <p style="font-size:13px; color:#756B60; line-height:1.6; margin-bottom:24px;">
        Selamat datang kembali. Silakan masuk untuk mengelola data kedai.
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div style="margin-bottom:18px;">

            <label for="email" style="display:block; font-size:13px; font-weight:600; color:#493D32; margin-bottom:7px;">
                Email
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="Masukkan email Anda"
                   style="width:100%; box-sizing:border-box; padding:12px 13px; border:1px solid #DDD5CA; border-radius:7px; background:#FFFFFF; color:#302820; font-size:13px; outline-color:#96704E;">

            <x-input-error :messages="$errors->get('email')" class="mt-2" />

        </div>

        <!-- Password -->
        <div style="margin-bottom:16px;">

            <label for="password" style="display:block; font-size:13px; font-weight:600; color:#493D32; margin-bottom:7px;">
                Password
            </label>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan password Anda"
                   style="width:100%; box-sizing:border-box; padding:12px 13px; border:1px solid #DDD5CA; border-radius:7px; background:#FFFFFF; color:#302820; font-size:13px; outline-color:#96704E;">

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>

        <!-- Remember Me -->
        <div style="margin-bottom:18px;">

            <label for="remember_me" style="display:flex; align-items:center; gap:8px; font-size:13px; color:#756B60; cursor:pointer;">

                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       style="accent-color:#49372A;">

                Remember me

            </label>

        </div>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div style="text-align:right; margin-bottom:20px;">

                <a href="{{ route('password.request') }}"
                   style="font-size:12px; color:#96704E; text-decoration:none;">
                    Forgot your password?
                </a>

            </div>
        @endif

        <!-- Login Button -->
        <button type="submit"
                style="display:block; width:100%; padding:12px; border:0; border-radius:7px; background:#49372A; color:#FFFFFF; font-size:14px; font-weight:700; letter-spacing:0.5px; cursor:pointer;">

            LOG IN

        </button>

    </form>

</x-guest-layout>
