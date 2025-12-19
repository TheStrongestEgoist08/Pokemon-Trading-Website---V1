const hp_element = document.getElementById('hp-score');
const attack_element = document.getElementById('attack-score');
const defense_element = document.getElementById('defense-score');
const speed_element = document.getElementById('speed-score');
const special_attack_element = document.getElementById('special-attack-score');
const special_defense_element = document.getElementById('special-defense-score');

// Define the max stat value
const maxStatValue = 500;

document.addEventListener("DOMContentLoaded", () => {
    // Parse stats from innerText instead of value
    const hp = parseInt(hp_element.textContent, 10);
    const attack = parseInt(attack_element.textContent, 10);
    const defense = parseInt(defense_element.textContent, 10);
    const speed = parseInt(speed_element.textContent, 10);
    const specialAttack = parseInt(special_attack_element.textContent, 10);
    const specialDefense = parseInt(special_defense_element.textContent, 10);

    // Function to set the stat bar width with animation
    const animateStatBar = (elementId, statValue) => {
        const statElement = document.getElementById(elementId);
        const calculatedWidth = `${(statValue / maxStatValue) * 100}%`;

        // Reset to 0 width briefly to re-trigger the animation
        statElement.style.width = '0';
        setTimeout(() => {
            statElement.style.width = calculatedWidth; // Set target width
        }, 50); // Small delay to let the 0 width take effect
    };

    // Apply animation to each stat bar
    animateStatBar('hp-stat', hp);
    animateStatBar('attack-stat', attack);
    animateStatBar('defense-stat', defense);
    animateStatBar('speed-stat', speed);
    animateStatBar('special-attack-stat', specialAttack);
    animateStatBar('special-defense-stat', specialDefense);
});
