document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("pokemon_modal");
    const closeModalButton = document.querySelector(".pokemon-close");

    const modalImage = document.getElementById("pokemon-modal-image");
    const modalName = document.getElementById("pokemon-modal-name");
    const modalNumber = document.getElementById("pokemon-modal-number");
    const modalDescription = document.getElementById("pokemon-modal-description");
    const modalType1 = document.getElementById("pokemon-modal-type1");
    const modalType2 = document.getElementById("pokemon-modal-type2");
    const modalHeight = document.getElementById("pokemon-modal-height");
    const modalWeight = document.getElementById("pokemon-modal-weight");
    const evolutionContainer = document.getElementById("pokemon-evolution-line");

    const movesContainer = document.querySelector('.moves-container');
    const abilitiesContainer = document.querySelector('.abilities-container');

    const modalMoves = document.querySelector('.moves');
    const modalAbilities = document.querySelector('.abilities');

    // Add click event to each Pokémon card
    document.querySelectorAll(".pokemon_card").forEach(card => {
        card.addEventListener("click", function() {
            const pokemonData = {
                image: this.querySelector("img").src,
                name: this.querySelector(".details p:first-child").textContent,
                number: this.querySelector(".details p:nth-child(2)").textContent,
                description: this.querySelector("img").title,
                type1: this.getAttribute("data-type1"),
                type2: this.getAttribute("data-type2"),
                height: this.getAttribute("data-height"),
                weight: this.getAttribute("data-weight"),
                evolutionLine: this.getAttribute("data-evolution-line"),
            };

            const maxStatValue = 200;

            const hp = card.getAttribute('data-hp');
            const attack = card.getAttribute('data-attack');
            const defense = card.getAttribute('data-defense');
            const speed = card.getAttribute('data-speed');
            const specialAttack = card.getAttribute('data-special-attack');
            const specialDefense = card.getAttribute('data-special-defense');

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

            /// Set width of each stat bar as a percentage of the max stat value (500)
            document.getElementById('hp-stat').style.width = `${(hp / maxStatValue) * 100}%`;
            document.getElementById('attack-stat').style.width = `${(attack / maxStatValue) * 100}%`;
            document.getElementById('defense-stat').style.width = `${(defense / maxStatValue) * 100}%`;
            document.getElementById('speed-stat').style.width = `${(speed / maxStatValue) * 100}%`;
            document.getElementById('special-attack-stat').style.width = `${(specialAttack / maxStatValue) * 100}%`;
            document.getElementById('special-defense-stat').style.width = `${(specialDefense / maxStatValue) * 100}%`;

            // Apply animation to each stat bar
            animateStatBar('hp-stat', hp);
            animateStatBar('attack-stat', attack);
            animateStatBar('defense-stat', defense);
            animateStatBar('speed-stat', speed);
            animateStatBar('special-attack-stat', specialAttack);
            animateStatBar('special-defense-stat', specialDefense);

            // Display scores for each stat
            document.getElementById('hp-score').textContent = hp;
            document.getElementById('attack-score').textContent = attack;
            document.getElementById('defense-score').textContent = defense;
            document.getElementById('speed-score').textContent = speed;
            document.getElementById('special-attack-score').textContent = specialAttack;
            document.getElementById('special-defense-score').textContent = specialDefense;

            // Populate modal with Pokémon data
            modalImage.src = pokemonData.image;
            modalName.textContent = pokemonData.name;
            modalNumber.textContent = pokemonData.number;
            modalDescription.textContent = pokemonData.description;

            modalType1.textContent = pokemonData.type1 || "None";
            modalType1.style.backgroundColor = `var(--type-${pokemonData.type1 ? pokemonData.type1.toLowerCase() : 'none'})`;

            if (pokemonData.type2 !== 'None') {
                modalType2.style.display = "inline";
                modalType2.textContent = pokemonData.type2;
                modalType2.style.backgroundColor = `var(--type-${pokemonData.type2.toLowerCase()})`;
            } else {
                modalType2.textContent = '';
                modalType2.style.display = 'none';
            }

            modalHeight.textContent = "Height: " + pokemonData.height + " m";
            modalWeight.textContent = "Weight: " + pokemonData.weight + " kg";

            evolutionContainer.innerHTML = "";

            // Get all Pokémon cards with the same evolution line
            const evolutionCards = document.querySelectorAll(`.pokemon_card[data-evolution-line="${pokemonData.evolutionLine}"]`);

            // Iterate over evolution cards and display them with arrows
            evolutionCards.forEach((evolutionCard, index) => {

                const evolutionImage = evolutionCard.querySelector("img").src;
                const evolutionName = evolutionCard.querySelector(".details p:first-child").textContent;

                const evolutionDiv = document.createElement("div");
                evolutionDiv.classList.add("evolution-entry");
                evolutionDiv.innerHTML = `<img src="${evolutionImage}" alt="${evolutionName}" width="150px" height="150px"><p>${evolutionName}</p>`;

                evolutionContainer.appendChild(evolutionDiv);

                // Add an arrow if it's not the last entry
                if (index < evolutionCards.length - 1) {
                    const arrowDiv = document.createElement("div");
                    arrowDiv.classList.add("evolution-arrow");

                    const arrowImage = document.createElement("img");
                    arrowImage.src = "assets/images/icons/Arrow.png";
                    arrowImage.alt = "Arrow";
                    arrowImage.classList.add("arrow-image");

                    arrowImage.width = 50;
                    arrowImage.height = 50;

                    evolutionContainer.appendChild(arrowImage);
                    evolutionContainer.appendChild(arrowDiv);
                }
            });

            // Clear previous moves and abilities
            modalMoves.innerHTML = '';
            modalAbilities.innerHTML = '';

            // Get possible moves filtered by types
            const moves = Array.from(movesContainer.querySelectorAll('.move'))
                .filter(move => {
                    const moveType = move.getAttribute('data-type'); // Assuming each move has a `data-type` attribute
                    return moveType === pokemonData.type1 || moveType === pokemonData.type2;
                });

            moves.forEach(move => {
                const moveElement = document.createElement('p');
                moveElement.textContent = move.getAttribute('data-moves');

                const moveType = move.getAttribute('data-type');

                moveElement.style.backgroundColor = `var(--type-${moveType.toLowerCase()})`;

                moveElement.classList.add(`move`);

                modalMoves.appendChild(moveElement);
            });

            // Get possible abilities filtered by types
            const abilities = Array.from(abilitiesContainer.querySelectorAll('.ability'))
                .filter(ability => {
                    const abilityType = ability.getAttribute('data-type'); // Assuming each ability has a `data-type` attribute
                    return abilityType === pokemonData.type1 || abilityType === pokemonData.type2;
                });

            abilities.forEach(ability => {
                const abilityElement = document.createElement('p');
                abilityElement.textContent = ability.getAttribute('data-abilities');

                const abilityType = ability.getAttribute('data-type');

                abilityElement.style.backgroundColor = `var(--type-${abilityType.toLowerCase()})`;

                abilityElement.classList.add(`ability`);
                modalAbilities.appendChild(abilityElement);
            });

            // Display the modal
            modal.style.display = "block";
        });
    });

    // Close the modal when the close button is clicked
    closeModalButton.onclick = function() {
        modal.style.display = "none";
    };

    // Close the modal when clicking outside the modal content
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };
});

