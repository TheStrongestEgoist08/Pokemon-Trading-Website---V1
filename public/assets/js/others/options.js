document.addEventListener('DOMContentLoaded', () => {
    // Get all select elements
    const selectElements = document.querySelectorAll('select');

    // Function to update options in other dropdowns
    const updateDropdowns = () => {
        // Get all selected values
        const selectedValues = Array.from(selectElements)
            .map(select => select.value)
            .filter(value => value !== ""); // Exclude empty selections

        // Update each select dropdown
        selectElements.forEach(select => {
            const options = select.querySelectorAll('option');

            options.forEach(option => {
                if (selectedValues.includes(option.value) && option.value !== select.value) {
                    option.style.display = 'none'; // Hide selected options from other dropdowns
                } else {
                    option.style.display = 'block'; // Show options if not selected
                }
            });
        });
    };

    // Attach event listener to each select
    selectElements.forEach(select => {
        select.addEventListener('change', updateDropdowns);
    });

    // Initial update to ensure proper visibility
    updateDropdowns();
});
