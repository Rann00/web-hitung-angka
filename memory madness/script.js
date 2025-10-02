const cardValues = [
    'A', 'A', 'B', 'B', 'C', 'C', 'D', 'D', 
    'E', 'E', 'F', 'F', 'G', 'G', 'H', 'H'
];
let shuffledCards = [];
let firstCard = null;
let secondCard = null;
let matchedPairs = 0;

const gameBoard = document.getElementById('game-board');
const restartButton = document.getElementById('restartButton');

// Mengacak array
function shuffle(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}

// Menampilkan kartu
function createCard(value) {
    const card = document.createElement('div');
    card.classList.add('card');
    card.dataset.value = value;
    card.textContent = value; // Menampilkan nilai kartu
    card.addEventListener('click', flipCard);
    return card;
}

// Membalik kartu
function flipCard() {
    if (this === firstCard || this.classList.contains('flipped') || secondCard) return;
    
    this.classList.add('flipped');
    if (!firstCard) {
        firstCard = this;
    } else {
        secondCard = this;
        checkMatch();
    }
}

// Mengecek pasangan kartu
function checkMatch() {
    if (firstCard.dataset.value === secondCard.dataset.value) {
        matchedPairs++;
        resetCards();
        if (matchedPairs === cardValues.length / 2) {
            setTimeout(() => alert('Selamat! Kamu menang!'), 100);
        }
    } else {
        setTimeout(() => {
            firstCard.classList.remove('flipped');
            secondCard.classList.remove('flipped');
            resetCards();
        }, 1000);
    }
}

// Mengatur ulang kartu
function resetCards() {
    firstCard = null;
    secondCard = null;
}

// Memulai permainan
function startGame() {
    shuffledCards = [...cardValues];
    shuffle(shuffledCards);
    gameBoard.innerHTML = '';
    shuffledCards.forEach(value => {
        gameBoard.appendChild(createCard(value));
    });
}

// Memulai ulang permainan
restartButton.addEventListener('click', startGame);

// Memulai permainan pertama kali
startGame();
