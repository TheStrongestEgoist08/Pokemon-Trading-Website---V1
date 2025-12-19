document.addEventListener('DOMContentLoaded', function () {
    const tradeSelector = document.getElementById('trades');
    const myTradesContent = document.getElementById('myTrades');
    const sentPokemonContent = document.getElementById('sentPokemon');

    tradeSelector.addEventListener('change', function () {
        if (this.value === 'myTrades') {
            myTradesContent.style.display = 'block';
            sentPokemonContent.style.display = 'none';
        } else if (this.value === 'sentPokemon') {
            myTradesContent.style.display = 'none';
            sentPokemonContent.style.display = 'block';
        }
    });

    // Initialize the view based on the default selected option
    if (tradeSelector.value === 'myTrades') {
        myTradesContent.style.display = 'block';
        sentPokemonContent.style.display = 'none';
    } else if (tradeSelector.value === 'sentPokemon') {
        myTradesContent.style.display = 'none';
        sentPokemonContent.style.display = 'block';
    }
});
