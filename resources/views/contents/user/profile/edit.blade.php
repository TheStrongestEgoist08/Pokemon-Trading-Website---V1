<!-- Edit Profile -->
<x-user.profile.profile-layout>

    @vite([
        'resources/css/contents/edit-profile.css'
    ])

    <div class="header">
        <h1>Your Profile</h1>
    </div>

    <form action="{{route('profile.update', $user->user_id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="container">

            <div class="profile-container">

                @if ($user->avatar == null)
                    <div class="image-container">
                        <img src="{{asset('assets/images/Icons/Profile-Icon.PNG')}}" alt="Profile-Picture" title="Your Profile" width="200px" height="200px" id="profileImage">
                    </div>
                @else
                    <div class="image-container">
                        <img src="{{asset('storage/' . $user->avatar)}}" alt="Profile-Picture" title="Your Profile" width="200px" height="200px" id="profileImage">
                    </div>
                @endif()

                <div class="input-container">
                    <input type="file" name="avatar" id="avatar" accept="image/*" onchange="previewImage(event)">
                    <label for="avatar" id="avatar-label">
                        <i class="bx bx-upload"></i>
                        Upload
                    </label>
                </div>

            </div>

            <div class="user-information">

                <div class="content">
                    <div class="inner-container">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" placeholder="Enter your first name">

                        @error('first_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="inner-container">
                        <label for="last_name">Last Name:</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" placeholder="Enter your last name">

                        @error('last_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="content">

                    <div class="inner-container">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" placeholder="Enter your username">

                        @error('username')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="inner-container">
                        <label for="age">Age:</label>
                        <input type="number" id="age" name="age" value="{{ old('age', $user->age) }}"placeholder="Enter your age" >

                        @error('age')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="button-container">
                    <div class="buttons">
                        <button type="submit" title="Save Changes" onclick="this.disabled=true; this.form.submit();">Save</button>
                    </div>

                    <div class="buttons">
                        <a href="{{route('profile')}}">
                            <button type="button" title="Cancel">Cancel</button>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </form>

    <script src="{{asset('assets/js/others/imagePreview.js')}}"></script>

</x-user.profile.profile-layout>
