
<!-- User Email Verification Notice -->
<x-auth.auth-layout>

    @vite(['resources/css/auth/forgot-password.css'])

    <div class="form-container">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{route('send-password-reset-link')}}">

            @csrf
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    Send Password Reset Link
                </button>

                <br><br>

                <a href="{{route('login')}}">
                    <button type="button">Go Back</button>
                </a>
            </div>
        </form>

        </div>
    </div>
</x-auth.auth-layout>
