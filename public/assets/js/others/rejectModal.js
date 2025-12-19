// accept modal js

const reject_btn = document.getElementById('reject_button');
const reject_modal = document.getElementById('rejectConfirmationModal');
const reject_confirm_btn = document.getElementById('reject_confirmBtn');
const reject_cancel_btn = document.getElementById('reject_cancelBtn');

reject_btn.addEventListener('click', () => {
    reject_modal.style.display = "flex";
});

reject_confirm_btn.addEventListener('click', () => {
    rejectForm.submit();
    reject_modal.style.display = 'none';
});


reject_cancel_btn.addEventListener('click', () => {
    reject_modal.style.display = 'none';
});

window.addEventListener('click', () => {
    if (event.target === modal) {
        reject_modal.style.display = 'none';
    }
});
