document.querySelectorAll('.pokemon_card').forEach(card => {
    const primaryType = card.getAttribute('data-type1');
    const secondaryType = card.getAttribute('data-type2');

    // Apply primary type background color from CSS
    card.style.backgroundColor = `var(--type-${primaryType.toLowerCase()})`;

    // Set box shadow color based on secondary type or default to gray
    if (secondaryType === 'None') {
        card.style.boxShadow = '0 4px 8px var(--type-none)';
    } else {
        card.style.boxShadow = `0 4px 8px var(--type-${secondaryType.toLowerCase()})`;
    }
});
