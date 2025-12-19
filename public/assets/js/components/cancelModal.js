// accept modal js

const cancel_btn = document.getElementById('cancel_button');
const cancel_modal = document.getElementById('cancelConfirmationModal');
const cancel_confirm_btn = document.getElementById('cancel_confirmBtn');
const cancel_cancel_btn = document.getElementById('cancel_cancelBtn');

cancel_btn.addEventListener('click', () => {
    cancel_modal.style.display = "flex";
});

cancel_confirm_btn.addEventListener('click', () => {
    cancelForm.submit();
    cancel_modal.style.display = 'none';
});


cancel_cancel_btn.addEventListener('click', () => {
    cancel_modal.style.display = 'none';
});

window.addEventListener('click', () => {
    if (event.target === modal) {
        cancel_modal.style.display = 'none';
    }
});
