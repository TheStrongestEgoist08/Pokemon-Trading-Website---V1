document.getElementById('trades').addEventListener('change', function () {
    const selectedValue = this.value;

    // Hide all sections first
    document.getElementById('pending').style.display = 'none';
    document.getElementById('accepted').style.display = 'none';
    document.getElementById('rejected').style.display = 'none';

    // Show the selected section
    if (selectedValue === 'pending') {
        document.getElementById('pending').style.display = 'block';
    } else if (selectedValue === 'accepted') {
        document.getElementById('accepted').style.display = 'block';
    } else if (selectedValue === 'rejected') {
        document.getElementById('rejected').style.display = 'block';
    }
});

// Initial display based on default selected value
document.getElementById('trades').dispatchEvent(new Event('change'));
