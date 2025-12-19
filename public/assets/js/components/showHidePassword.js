let a = false;
let b = false;
let c = false;

function show_password() {
    if(a == true) {
        document.getElementById('password').type='password';
        document.getElementById('password_icon1').src = '/assets/images/icons/hide-password-icon.jpg';
        a = false;
    } else {
        document.getElementById('password').type='text';
        document.getElementById('password_icon1').src = '/assets/images/icons/show-password-icon.jpg';
        a = true;
    }
}

function show_password_confirmation() {
    if(b == true) {
        document.getElementById('password_confirmation').type='password';
        document.getElementById('password_icon2').src = '/assets/images/icons/hide-password-icon.jpg';
        b = false;
    } else {
        document.getElementById('password_confirmation').type='text';
        document.getElementById('password_icon2').src = '/assets/images/icons/show-password-icon.jpg';
        b = true;
    }
}

function show_old_password() {
    if(c == true) {
        document.getElementById('old_password').type='password';
        document.getElementById('password_icon3').src = '/assets/images/icons/hide-password-icon.jpg';
        c = false;
    } else {
        document.getElementById('old_password').type='text';
        document.getElementById('password_icon3').src = '/assets/images/icons/show-password-icon.jpg';
        c = true;
    }
}
