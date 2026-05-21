@extends('layouts.app')
@section('title', 'Raining Food - Mini Game')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="text-center mb-6">
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">🌧️ Raining Food!</h1>
        <p class="text-sage-600">Click or use <kbd class="px-2 py-1 bg-sage-100 rounded text-sm font-mono">← →</kbd> arrow keys to move, <kbd class="px-2 py-1 bg-sage-100 rounded text-sm font-mono">Space</kbd> to catch!</p>
    </div>

    {{-- Score + High Score Bar --}}
    <div class="card p-4 mb-4 flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-6">
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-900" id="score-display">0</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Score</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-amber-500" id="highscore-display">0</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">🏆 Best Score</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-700" id="caught-display">0</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Caught</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-600" id="level-display">1</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Level</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-500" id="timer-display">0s</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Time</p>
            </div>
        </div>
        <div class="flex gap-2">
            <button onclick="startGame()" id="start-btn" class="btn-primary">▶ Start</button>
            <button onclick="togglePause()" id="pause-btn" class="btn-secondary hidden">⏸ Pause</button>
            <a href="{{ route('recipes.index') }}" class="btn-secondary">🍳 Recipes</a>
        </div>
    </div>

    {{-- Game Area --}}
    <div class="relative card overflow-hidden" id="game-wrapper"
         style="height:520px; background:linear-gradient(180deg,#87ceeb 0%,#b0e2ff 40%,#c8f0c8 100%);">
        <div class="absolute top-4 left-12 text-5xl opacity-70 select-none pointer-events-none">☁️</div>
        <div class="absolute top-2 right-24 text-4xl opacity-60 select-none pointer-events-none">☁️</div>
        <div class="absolute top-8 left-1/3 text-3xl opacity-50 select-none pointer-events-none">☁️</div>

        {{-- Grass --}}
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-sage-400/60 rounded-b-2xl flex items-center justify-center pointer-events-none">
            <p class="text-sage-800 text-sm font-medium select-none">🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿</p>
        </div>

        {{-- Player basket (keyboard mode) --}}
        <div id="player-basket" class="absolute text-4xl select-none pointer-events-none"
             style="bottom:68px;left:50%;transform:translateX(-50%);transition:left 0.08s linear;font-size:3rem;">🧺</div>

        {{-- Falling items container --}}
        <div id="game-area" class="absolute inset-0" style="height:520px;overflow:hidden;"></div>

        {{-- Start overlay --}}
        <div id="start-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/30 backdrop-blur-sm rounded-2xl">
            <div class="text-7xl mb-4 animate-bounce">🌧️</div>
            <h2 class="font-display text-3xl font-bold text-white mb-3">Raining Food!</h2>
            <p class="text-white/90 text-center max-w-sm mb-2 px-4">
                🖱️ <strong>Click</strong> falling food directly, or<br>
                ⌨️ Use <strong>← →</strong> to move basket, <strong>Space</strong> to catch
            </p>
            <p class="text-white/70 text-sm mb-6">Avoid junk food & non-food items!</p>
            <button onclick="startGame()" class="btn-primary text-lg px-8 py-4 bg-cream-300 text-sage-900 hover:bg-cream-200">
                🎮 Start Game
            </button>
        </div>

        {{-- Game Over overlay --}}
        <div id="gameover-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/50 backdrop-blur-sm rounded-2xl hidden">
            <div class="text-7xl mb-3">💥</div>
            <h2 class="font-display text-3xl font-bold text-white mb-1">Game Over!</h2>
            <p class="text-white/80 mb-4">You caught a bad item!</p>
            <div class="flex gap-8 mb-2">
                <div class="text-center">
                    <p class="text-cream-300 text-2xl font-bold font-mono"><span id="final-score">0</span></p>
                    <p class="text-white/60 text-xs uppercase tracking-wide">Score</p>
                </div>
                <div class="text-center">
                    <p class="text-amber-300 text-2xl font-bold font-mono"><span id="final-caught">0</span></p>
                    <p class="text-white/60 text-xs uppercase tracking-wide">Caught</p>
                </div>
                <div class="text-center">
                    <p class="text-green-300 text-2xl font-bold font-mono"><span id="final-time">0s</span></p>
                    <p class="text-white/60 text-xs uppercase tracking-wide">Survived</p>
                </div>
            </div>
            <p id="new-highscore-msg" class="text-amber-300 font-bold text-lg mb-4 hidden">🏆 New High Score!</p>
            <div class="flex gap-3">
                <button onclick="startGame()" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">🔄 Play Again</button>
                <a href="{{ route('recipes.index') }}" class="btn-secondary border-white/50 text-white hover:bg-white/20">🍳 Find Recipe</a>
            </div>
        </div>

        {{-- Pause overlay --}}
        <div id="pause-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 backdrop-blur-sm rounded-2xl hidden">
            <div class="text-7xl mb-4">⏸️</div>
            <h2 class="font-display text-3xl font-bold text-white mb-6">Paused</h2>
            <button onclick="togglePause()" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">▶ Resume</button>
        </div>
    </div>

    {{-- High Score Board + Legend --}}
    <div class="grid sm:grid-cols-2 gap-4 mt-6">
        <div class="card p-5">
            <h3 class="font-semibold text-sage-800 mb-3">🏆 High Score Board</h3>
            <div id="highscore-board" class="space-y-2 text-sm text-sage-600">
                <p class="text-sage-400 italic">Play to set your records!</p>
            </div>
        </div>
        <div class="card p-5">
            <h3 class="font-semibold text-sage-800 mb-3">Controls</h3>
            <div class="space-y-2 text-sm text-sage-600">
                <p>🖱️ <strong>Click</strong> on a falling item to catch it</p>
                <p>⬅️➡️ <strong>Arrow keys</strong> — move the basket</p>
                <p>⎵ <strong>Spacebar</strong> — catch item above basket</p>
                <p>⏸ <strong>P</strong> — pause / resume</p>
            </div>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 mt-4">
        <div class="card p-5">
            <h3 class="font-semibold text-sage-800 mb-3 flex items-center gap-2">✅ Catch These</h3>
            <div class="flex flex-wrap gap-2 text-2xl">
                <span>🍎</span><span>🥦</span><span>🥕</span><span>🫐</span><span>🍌</span>
                <span>🍇</span><span>🌽</span><span>🍅</span><span>🍓</span><span>🍑</span>
                <span>🍐</span><span>🍋</span><span>🍈</span><span>🍉</span><span>🍒</span>
            </div>
        </div>
        <div class="card p-5 bg-red-50">
            <h3 class="font-semibold text-rust-600 mb-3">❌ Avoid These</h3>
            <div class="flex flex-wrap gap-2 text-2xl">
                <span>🍬</span><span>🍭</span><span>🍫</span><span>🎂</span><span>🍟</span>
                <span>🌭</span><span>💣</span><span>💀</span><span>🪨</span><span>💉</span><span>💊</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ── Config ─────────────────────────────────────────────────────
const GOOD_ITEMS = ['🍎','🥦','🥕','🫐','🍌','🍇','🌽','🍅','🍓','🍑','🍐','🍋','🍈','🍉','🍒','🥝','🫒','🫑','🥑','🍆','🥬','🧅','🧄','🌶️','🫛'];
const BAD_ITEMS  = ['🍬','🍭','🍫','🎂','🍟','🌭','💣','💀','🪨','💉','💊','🍪','🧁','🍩','🍦'];

const GAME_HEIGHT    = 520;
const GRASS_HEIGHT   = 68;
const BASE_FALL_TIME = 3500;
const SPAWN_INTERVAL = 850;
const ITEM_SIZE      = 52;
const BASKET_SPEED   = 12;
const BASKET_WIDTH   = 60;
const CATCH_RADIUS   = 55;

// ── State ──────────────────────────────────────────────────────
let score = 0, caught = 0, level = 1;
let isRunning = false, isPaused = false;
let spawnTimer = null, animFrame = null, timerInterval = null;
let elapsedSeconds = 0;
let items = [];
let basketX = 0;
let keys = { left: false, right: false, space: false };
let spacePressedLast = false;

// High scores stored in localStorage
let highScores = JSON.parse(localStorage.getItem('fridgechef_hs') || '{"score":0,"caught":0,"time":0}');

// ── DOM ─────────────────────────────────────────────────────────
const gameArea        = document.getElementById('game-area');
const gameWrapper     = document.getElementById('game-wrapper');
const basket          = document.getElementById('player-basket');
const scoreEl         = document.getElementById('score-display');
const caughtEl        = document.getElementById('caught-display');
const levelEl         = document.getElementById('level-display');
const timerEl         = document.getElementById('timer-display');
const hsEl            = document.getElementById('highscore-display');
const startOverlay    = document.getElementById('start-overlay');
const gameoverOverlay = document.getElementById('gameover-overlay');
const pauseOverlay    = document.getElementById('pause-overlay');
const startBtn        = document.getElementById('start-btn');
const pauseBtn        = document.getElementById('pause-btn');

// ── High score display ─────────────────────────────────────────
function loadHighScores() {
    hsEl.textContent = highScores.score;
    const board = document.getElementById('highscore-board');
    if (highScores.score > 0) {
        board.innerHTML = `
            <div class="flex justify-between py-1 border-b border-sage-100"><span>🏆 Best Score</span><strong>${highScores.score}</strong></div>
            <div class="flex justify-between py-1 border-b border-sage-100"><span>🎯 Most Caught</span><strong>${highScores.caught}</strong></div>
            <div class="flex justify-between py-1"><span>⏱️ Longest Survival</span><strong>${highScores.time}s</strong></div>`;
    }
}

function checkHighScore() {
    let isNew = false;
    if (score > highScores.score)   { highScores.score  = score;          isNew = true; }
    if (caught > highScores.caught) { highScores.caught = caught;         isNew = true; }
    if (elapsedSeconds > highScores.time) { highScores.time = elapsedSeconds; isNew = true; }
    localStorage.setItem('fridgechef_hs', JSON.stringify(highScores));
    return isNew;
}

// ── Helpers ────────────────────────────────────────────────────
function getFallDuration() {
    return Math.max(1100, BASE_FALL_TIME - (level - 1) * 180);
}

function updateBasketDOM() {
    basket.style.left = basketX + 'px';
    basket.style.transform = 'translateX(0)';
}

function initBasket() {
    basketX = (gameWrapper.offsetWidth - BASKET_WIDTH) / 2;
    updateBasketDOM();
}

// ── Spawn ──────────────────────────────────────────────────────
function spawnItem() {
    if (!isRunning || isPaused) return;
    const isBad = Math.random() < 0.28;
    const emoji = isBad
        ? BAD_ITEMS[Math.floor(Math.random() * BAD_ITEMS.length)]
        : GOOD_ITEMS[Math.floor(Math.random() * GOOD_ITEMS.length)];

    const maxX = gameWrapper.offsetWidth - ITEM_SIZE - 10;
    const x    = Math.random() * maxX + 5;
    const fallDuration = getFallDuration() + (Math.random() - 0.5) * 500;

    const el = document.createElement('div');
    el.textContent = emoji;
    el.style.cssText = `position:absolute;left:${x}px;top:-${ITEM_SIZE}px;font-size:${ITEM_SIZE}px;line-height:1;cursor:pointer;user-select:none;transition:transform 0.1s ease;`;
    el.addEventListener('mouseenter', () => el.style.transform = 'scale(1.2)');
    el.addEventListener('mouseleave', () => el.style.transform = 'scale(1)');

    const startTime = performance.now();
    const item = { el, isBad, x, startTime, fallDuration, active: true, currentY: -ITEM_SIZE };
    items.push(item);
    gameArea.appendChild(el);

    // Click to catch (mouse control)
    el.addEventListener('click', e => {
        e.stopPropagation();
        if (!item.active || !isRunning || isPaused) return;
        catchItem(item);
    });
}

// ── Catch logic ────────────────────────────────────────────────
function catchItem(item) {
    if (!item.active) return;
    item.active = false;

    if (item.isBad) {
        showFx(item.el, '💥', false);
        gameOver();
    } else {
        score  += 10;
        caught += 1;
        level   = 1 + Math.floor(score / 60);
        scoreEl.textContent  = score;
        caughtEl.textContent = caught;
        levelEl.textContent  = level;
        showFx(item.el, '+10', true);
        setTimeout(() => item.el.remove(), 200);
    }
}

function showFx(el, text, good) {
    const fx = document.createElement('div');
    fx.textContent = text;
    fx.style.cssText = `position:absolute;left:${parseInt(el.style.left)+ITEM_SIZE/2}px;top:${parseInt(el.style.top)}px;transform:translateX(-50%);font-size:${good?'1rem':'1.8rem'};font-weight:bold;color:${good?'#4a7650':'#c05f35'};pointer-events:none;z-index:100;animation:hitAnim 0.6s ease forwards;`;
    gameArea.appendChild(fx);
    const s = document.createElement('style');
    s.textContent = `@keyframes hitAnim{0%{opacity:1;transform:translateX(-50%) scale(1)}100%{opacity:0;transform:translateX(-50%) translateY(-40px) scale(1.5)}}`;
    document.head.appendChild(s);
    setTimeout(() => { fx.remove(); s.remove(); }, 700);
}

// ── Keyboard basket catch (spacebar) ──────────────────────────
function tryBasketCatch() {
    if (!isRunning || isPaused) return;
    const basketBottom = GAME_HEIGHT - GRASS_HEIGHT;
    const basketTop    = basketBottom - 60;
    const basketCenter = basketX + BASKET_WIDTH / 2;

    for (const item of items) {
        if (!item.active) continue;
        const itemCenterX = item.x + ITEM_SIZE / 2;
        const itemY       = item.currentY + ITEM_SIZE;
        const dx = Math.abs(itemCenterX - basketCenter);
        const dy = Math.abs(itemY - basketBottom);
        if (dx < CATCH_RADIUS && dy < 80) {
            catchItem(item);
            break;
        }
    }
}

// ── Game loop ──────────────────────────────────────────────────
function gameLoop(timestamp) {
    if (!isRunning || isPaused) return;

    // Move basket with keyboard
    const wrapW = gameWrapper.offsetWidth;
    if (keys.left)  basketX = Math.max(0, basketX - BASKET_SPEED);
    if (keys.right) basketX = Math.min(wrapW - BASKET_WIDTH, basketX + BASKET_SPEED);
    updateBasketDOM();

    // Spacebar catch (detect press edge)
    if (keys.space && !spacePressedLast) tryBasketCatch();
    spacePressedLast = keys.space;

    // Move items
    items = items.filter(item => {
        if (!item.active) return false;
        const elapsed  = timestamp - item.startTime;
        const progress = elapsed / item.fallDuration;
        const y = -ITEM_SIZE + progress * (GAME_HEIGHT + ITEM_SIZE);
        item.currentY = y;
        item.el.style.top = `${y}px`;
        if (y > GAME_HEIGHT) { item.el.remove(); return false; }
        return true;
    });

    animFrame = requestAnimationFrame(gameLoop);
}

// ── Game control ───────────────────────────────────────────────
function startGame() {
    score = 0; caught = 0; level = 1; elapsedSeconds = 0;
    isRunning = true; isPaused = false;
    items.forEach(i => i.el.remove()); items = [];
    scoreEl.textContent = '0'; caughtEl.textContent = '0';
    levelEl.textContent = '1'; timerEl.textContent = '0s';

    initBasket();

    [startOverlay, gameoverOverlay, pauseOverlay].forEach(o => o.classList.add('hidden'));
    startBtn.classList.add('hidden');
    pauseBtn.classList.remove('hidden');

    clearInterval(spawnTimer);
    spawnTimer = setInterval(spawnItem, SPAWN_INTERVAL);
    spawnItem();

    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        if (!isPaused) { elapsedSeconds++; timerEl.textContent = elapsedSeconds + 's'; }
    }, 1000);

    cancelAnimationFrame(animFrame);
    animFrame = requestAnimationFrame(gameLoop);
}

function togglePause() {
    if (!isRunning) return;
    isPaused = !isPaused;
    if (isPaused) {
        pauseOverlay.classList.remove('hidden');
        pauseBtn.textContent = '▶ Resume';
    } else {
        pauseOverlay.classList.add('hidden');
        pauseBtn.textContent = '⏸ Pause';
        const now = performance.now();
        items.forEach(item => {
            const curY = item.currentY;
            const progress = (curY + ITEM_SIZE) / (GAME_HEIGHT + ITEM_SIZE);
            item.startTime = now - item.fallDuration * progress;
        });
        animFrame = requestAnimationFrame(gameLoop);
    }
}

function gameOver() {
    isRunning = false;
    clearInterval(spawnTimer);
    clearInterval(timerInterval);
    cancelAnimationFrame(animFrame);

    document.getElementById('final-score').textContent  = score;
    document.getElementById('final-caught').textContent = caught;
    document.getElementById('final-time').textContent   = elapsedSeconds + 's';

    const isNew = checkHighScore();
    document.getElementById('new-highscore-msg').classList.toggle('hidden', !isNew);
    loadHighScores();

    gameoverOverlay.classList.remove('hidden');
    startBtn.classList.remove('hidden');
    pauseBtn.classList.add('hidden');

    setTimeout(() => { items.forEach(i => i.el.remove()); items = []; }, 500);
}

// ── Keyboard events ────────────────────────────────────────────
document.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft')  { keys.left  = true; e.preventDefault(); }
    if (e.key === 'ArrowRight') { keys.right = true; e.preventDefault(); }
    if (e.key === ' ')          { keys.space = true; e.preventDefault(); }
    if (e.key === 'p' || e.key === 'P') { if (isRunning) togglePause(); }
});
document.addEventListener('keyup', e => {
    if (e.key === 'ArrowLeft')  keys.left  = false;
    if (e.key === 'ArrowRight') keys.right = false;
    if (e.key === ' ')          keys.space = false;
});

// ── Init ───────────────────────────────────────────────────────
loadHighScores();
</script>
@endpush
