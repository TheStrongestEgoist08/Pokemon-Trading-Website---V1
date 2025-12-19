// release modal js

const release_btn = document.getElementById('release_button');
const modal = document.getElementById('confirmationModal');
const confirm_btn = document.getElementById('confirmBtn');
const cancel_btn = document.getElementById('cancelBtn');

release_btn.addEventListener('click', () => {
    modal.style.display = "flex";
});

confirm_btn.addEventListener('click', () => {
    releaseForm.submit();
    modal.style.display = 'none';
});


cancel_btn.addEventListener('click', () => {
    modal.style.display = 'none';
});

window.addEventListener('click', () => {
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});
