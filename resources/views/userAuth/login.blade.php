<x-auth.auth-layout>
    @vite(['resources/css/Auth/login.css'])

    <div class="container">
        <div class="header_container">
            <h2>Login</h2>
        </div>

        <form action="{{route('authenticate')}}" method="POST">
            @csrf

            @error('email')
                <p class="error">{{$message}}</p>
            @enderror

            <div class="input-box">
                <label for="email">Email:</label>
                <input type="text" name="email" placeholder="Enter your email" minlength="10" maxlength="255" class="input @error('email') ring-red-500 @enderror">
            </div>

            <div class="input-box" id="password-container">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" placeholder="Enter your password">
                <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password()" class="password_icon" id="password_icon1">
            </div>

            <div class="check-box">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" onclick="this.disabled=true; this.form.submit();">Login</button>
            <button type="reset">Clear</button>

            <div class="link">
                <span style="color: #fff">Don't have an account? </span>
                <a href="{{route('register')}}">Register here.</a>
            </div>

            <div class="link">
                <a href="{{route('forget-password')}}">
                    Forgot password?
                </a>
            </div>
        </form>
    </div>

    <script src="{{asset('assets/js/components/showHidePassword.js')}}"></script>

</x-auth.auth-layout>
