<!-- Reset Password Form -->
<x-auth.auth-layout>

    @vite(['resources/css/auth/reset-password.css'])

    <div class="form-container">

        <header>
            <h1>Reset Password</h1>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <section>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="outer-container">
                    <div class="password-container">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password">
                        <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password()" class="password_icon" id="password_icon1">
                    </div>

                    <div class="password-container">
                        <label for="password_confirmation">Confirm Password:</label>
                        <input type="password" name="password_confirmation" id="password_confirmation">
                        <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password_confirmation()" class="password_icon" id="password_icon2">
                    </div>
                </div>

                <br>

                <div class="form-group">
                    <button type="submit">
                        Reset Password
                    </button>

                    <br><br>

                    <a href="{{route('send-password-reset-link')}}">
                        <button type="button">
                            Cancel
                        </button>
                    </a>
                </div>
            </form>
        </section>

    </div>

    <script src="{{asset('assets/js/components/showHidePassword.js')}}"></script>
</x-auth.auth-layout>
