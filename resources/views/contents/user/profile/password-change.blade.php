<x-user.profile.profile-layout>

    @vite(['resources/css/contents/changePassword.css '])

    <form action="{{route('profile.update.password', ['id' => Crypt::encrypt(Auth::user()->user_id)])}}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="content-container">

            <div class="header">
                <h1>Change Password</h1>
            </div>

            @if (session('success'))
                <div class="alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @elseif (session('error'))
                <div class="alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="edit-profile-content">

                <div class="password-container">
                    <label for="old_password">Old Password:</label>
                    <input type="password" name="old_password" id="old_password" required minlength="8" maxlength="25">
                    <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_old_password()" class="password_icon" id="password_icon3">
                </div>

                <div class="password-container">
                    <label for="password">New Password</label>
                    <input type="password" name="password" id="password" required minlength="8" maxlength="25">
                    <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password()" class="password_icon" id="password_icon1">
                </div>

                <div class="password-container">
                    <label for="password_confirmation">Confirm New Password:</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" maxlength="25">
                    <img src="{{asset('assets/images/icons/hide-password-icon.jpg')}}" alt="" onclick="show_password_confirmation()" class="password_icon" id="password_icon2">
                </div>
            </div>

            <div class="buttons">
                <div class="button" id="save">
                    <button type="submit">Save</button>
                </div>

                <div class="button" id="clear">
                    <button type="reset">Clear</button>
                </div>

                <div class="button" id="cancel">
                    <a href="{{route('profile')}}">
                        <button type="button">Cancel</button>
                    </a>
                </div>
            </div>

        </div>
    </form>

    <script src="{{asset('assets/js/components/showHidePassword.js')}}"></script>
</x-user.profile.profile-layout>
