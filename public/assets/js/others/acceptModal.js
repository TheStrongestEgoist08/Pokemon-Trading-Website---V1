// accept modal js

const accept_btn = document.getElementById('accept_button');
const accept_modal = document.getElementById('acceptConfirmationModal');
const accept_confirm_btn = document.getElementById('accept_confirmBtn');
const accept_cancel_btn = document.getElementById('accept_cancelBtn');

accept_btn.addEventListener('click', () => {
    accept_modal.style.display = "flex";
});

accept_confirm_btn.addEventListener('click', () => {
    acceptForm.submit();
    accept_modal.style.display = 'none';
});


accept_cancel_btn.addEventListener('click', () => {
    accept_modal.style.display = 'none';
});

window.addEventListener('click', () => {
    if (event.target === modal) {
        accept_modal.style.display = 'none';
    }
});
