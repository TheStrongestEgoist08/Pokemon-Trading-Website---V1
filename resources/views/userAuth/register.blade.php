
<!-- Register Form -->
<x-auth.auth-layout>
    @vite(['resources/css/Auth/register.css'])

    <div class="container">
        <div class="header_container">
            <h2>Registration Form</h2>
        </div>

        <form action="{{route('store')}}" method="POST">
            @csrf

            <div class="column">
                <div class="input-box" id="names">
                    <label for="first_name">First Name:</label>
                    <input type="text" name="first_name" placeholder="First Name" minlength="1" maxlength="50" required value="{{ old('first_name', '') }}">

                    @error('first_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-box" id="names">
                    <label for="last_name">Last Name:</label>
                    <input type="text" name="last_name" placeholder="Last name" minlength="1" maxlength="50" required value="{{ old('last_name', '') }}">

                    @error('last_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-box">
                    <label for="age">Age:</label>
                    <input type="number" name="age" placeholder="Age" min="12" max="120" required value="{{ old('age', '') }}">

                    @error('age')
                        <span class="error">{{ $message }}</d>
                    @enderror
                </div>
            </div>

            <!--

            <div class="sex-box">
                <h3>Gender:</h3>
                <div class="sex-option">
                    <div class="option">
                        <input type="radio" name="sex" value="male" id="male" required>
                        <label for="male">Male</label>
                    </div>
                    <div class="option">
                        <input type="radio" name="sex" value="female" id="female" required>
                        <label for="female">Female</label>
                    </div>

                    @error('sex')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            -->
            <div class="column">
                <div class="input-box">
                    <label for="email">Email:</label>
                    <input type="email" name="email" placeholder="Enter your email" minlength="10" maxlength="255" required value="{{ old('email', '') }}">

                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-box">
                    <label for="username">Username:</label>
                    <input type="text" name="username" placeholder="Enter your username" minlength="8" maxlength="25" required value="{{ old('username', '') }}">

                    @error('username')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="column" id="passwords">
                <div class="input-box" id="password-container">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" minlength="8" maxlength="50" required value="{{ old('password', '') }}">
                    <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password()" class="password_icon" id="password_icon1">
                </div>

                <div class="input-box" id="re-enter-password-container">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-enter your password" minlength="8" maxlength="50" required value="{{ old('password_confirmation', '') }}">
                    <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password_confirmation()" class="password_icon" id="password_icon2">
                </div>

                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="column">
                <div class="input-box">
                    <button type="submit" onclick="this.disabled=true; this.form.submit();">Register</button>
                </div>
                <div class="input-box">
                    <button type="reset">Clear</button>
                </div>
            </div>

            <div class="login_link">
                <span style="color: #fff">Already registered?</span>
                <a href="{{route('login')}}"> Login here.</a>
            </div>
        </form>
    </div>

    <script src="{{asset('assets/js/components/showHidePassword.js')}}"></script>

</x-auth.auth-layout>
