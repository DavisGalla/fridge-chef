@extends('layouts.app')
@section('title', 'Raining Food - Mini Game')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="text-center mb-8">
        <h1 class="font-display text-4xl font-bold text-sage-900 mb-2">🌧️ Raining Food!</h1>
        <p class="text-sage-600">Click on <strong>healthy foods</strong> to score. Avoid <strong>junk food & non-food items</strong> — one wrong click ends the game!</p>
    </div>

    {{-- Score Bar --}}
    <div class="card p-4 mb-6 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-900" id="score-display">0</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Score</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-700" id="level-display">1</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Level</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-mono font-bold text-sage-600" id="speed-display">Normal</p>
                <p class="text-xs text-sage-400 uppercase tracking-wide">Speed</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="startGame()" id="start-btn" class="btn-primary">▶ Start</button>
            <button onclick="pauseGame()" id="pause-btn" class="btn-secondary hidden">⏸ Pause</button>
            <a href="{{ route('recipes.index') }}" class="btn-secondary">🍳 Recipes</a>
        </div>
    </div>

    {{-- Game Canvas --}}
    <div class="relative card overflow-hidden" style="height: 520px; background: linear-gradient(180deg, #87ceeb 0%, #b0e2ff 40%, #c8f0c8 100%);">
        {{-- Clouds decorative --}}
        <div class="absolute top-4 left-12 text-5xl opacity-70 select-none pointer-events-none">☁️</div>
        <div class="absolute top-2 right-24 text-4xl opacity-60 select-none pointer-events-none">☁️</div>
        <div class="absolute top-8 left-1/3 text-3xl opacity-50 select-none pointer-events-none">☁️</div>

        {{-- Grass strip at bottom --}}
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-sage-400/60 rounded-b-2xl flex items-center justify-center">
            <p class="text-sage-800 text-sm font-medium select-none">🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿🌿</p>
        </div>

        {{-- Game container --}}
        <div id="game-area" class="absolute inset-0" style="height: 520px; overflow: hidden;"></div>

        {{-- Start overlay --}}
        <div id="start-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/30 backdrop-blur-sm rounded-2xl">
            <div class="text-7xl mb-4 animate-bounce">🌧️</div>
            <h2 class="font-display text-3xl font-bold text-white mb-3">Raining Food!</h2>
            <p class="text-white/90 text-center max-w-sm mb-6 px-4">
                Click <span class="font-bold text-cream-300">healthy foods</span> (🍎🥦🥕🫐) for points.<br>
                Avoid <span class="font-bold text-red-300">junk food & non-food</span> (🍬🍟💣) or game over!
            </p>
            <button onclick="startGame()" class="btn-primary text-lg px-8 py-4 bg-cream-300 text-sage-900 hover:bg-cream-200">
                🎮 Start Game
            </button>
        </div>

        {{-- Game Over overlay --}}
        <div id="gameover-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/50 backdrop-blur-sm rounded-2xl hidden">
            <div class="text-7xl mb-4">💥</div>
            <h2 class="font-display text-3xl font-bold text-white mb-2">Game Over!</h2>
            <p class="text-white/80 text-lg mb-1">You clicked something bad!</p>
            <p class="text-cream-300 text-2xl font-bold font-mono mb-6">Score: <span id="final-score">0</span></p>
            <div class="flex gap-3">
                <button onclick="startGame()" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">
                    🔄 Play Again
                </button>
                <a href="{{ route('recipes.index') }}" class="btn-secondary border-white/50 text-white hover:bg-white/20">
                    🍳 Find Recipe
                </a>
            </div>
        </div>

        {{-- Paused overlay --}}
        <div id="pause-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 backdrop-blur-sm rounded-2xl hidden">
            <div class="text-7xl mb-4">⏸️</div>
            <h2 class="font-display text-3xl font-bold text-white mb-6">Paused</h2>
            <button onclick="resumeGame()" class="btn-primary bg-cream-300 text-sage-900 hover:bg-cream-200">
                ▶ Resume
            </button>
        </div>
    </div>

    {{-- Legend --}}
    <div class="grid sm:grid-cols-2 gap-4 mt-6">
        <div class="card p-5">
            <h3 class="font-semibold text-sage-800 mb-3 flex items-center gap-2">✅ Catch These (Healthy Food)</h3>
            <div class="flex flex-wrap gap-2 text-2xl">
                <span title="Apple">🍎</span><span title="Broccoli">🥦</span><span title="Carrot">🥕</span>
                <span title="Blueberries">🫐</span><span title="Banana">🍌</span><span title="Grapes">🍇</span>
                <span title="Corn">🌽</span><span title="Tomato">🍅</span><span title="Strawberry">🍓</span>
                <span title="Peach">🍑</span><span title="Pear">🍐</span><span title="Lemon">🍋</span>
                <span title="Melon">🍈</span><span title="Watermelon">🍉</span><span title="Cherry">🍒</span>
            </div>
        </div>
        <div class="card p-5 border-rust-200 bg-red-50">
            <h3 class="font-semibold text-rust-600 mb-3 flex items-center gap-2">❌ Avoid These (Bad Items)</h3>
            <div class="flex flex-wrap gap-2 text-2xl">
                <span title="Candy">🍬</span><span title="Lollipop">🍭</span><span title="Chocolate">🍫</span>
                <span title="Cake">🎂</span><span title="French Fries">🍟</span><span title="Hot Dog">🌭</span>
                <span title="Bomb">💣</span><span title="Skull">💀</span><span title="Rock">🪨</span>
                <span title="Syringe">💉</span><span title="Pill">💊</span>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// ─── Game Configuration ───────────────────────────────────────────
const GOOD_ITEMS = ['🍎','🥦','🥕','🫐','🍌','🍇','🌽','🍅','🍓','🍑','🍐','🍋','🍈','🍉','🍒','🥝','🫒','🫑','🥑','🍆','🥬','🧅','🧄','🌶️','🫛'];
const BAD_ITEMS  = ['🍬','🍭','🍫','🎂','🍟','🌭','💣','💀','🪨','💉','💊','🍪','🧁','🍩','🍦'];

const GAME_HEIGHT    = 520;
const BASE_FALL_TIME = 3500;  // ms for level 1
const SPAWN_INTERVAL = 900;   // ms between spawns
const ITEM_SIZE      = 52;

let score      = 0;
let level      = 1;
let isRunning  = false;
let isPaused   = false;
let spawnTimer = null;
let items      = [];
let animFrame  = null;
let lastTime   = 0;

// ─── DOM refs ─────────────────────────────────────────────────────
const gameArea         = document.getElementById('game-area');
const scoreDisplay     = document.getElementById('score-display');
const levelDisplay     = document.getElementById('level-display');
const speedDisplay     = document.getElementById('speed-display');
const startOverlay     = document.getElementById('start-overlay');
const gameoverOverlay  = document.getElementById('gameover-overlay');
const pauseOverlay     = document.getElementById('pause-overlay');
const finalScoreEl     = document.getElementById('final-score');
const startBtn         = document.getElementById('start-btn');
const pauseBtn         = document.getElementById('pause-btn');

// ─── Game state helpers ───────────────────────────────────────────
function getFallDuration() {
    // Gets faster every 5 levels
    return Math.max(1200, BASE_FALL_TIME - (level - 1) * 200);
}

function getSpeedLabel() {
    if (level <= 2) return 'Normal';
    if (level <= 5) return 'Fast';
    if (level <= 8) return 'Faster!';
    return '🔥 MAX';
}

function updateLevel() {
    level = 1 + Math.floor(score / 50);
    levelDisplay.textContent = level;
    speedDisplay.textContent = getSpeedLabel();
}

// ─── Spawn items ──────────────────────────────────────────────────
function spawnItem() {
    if (!isRunning || isPaused) return;

    const isBad = Math.random() < 0.3;  // 30% chance bad
    const emoji = isBad
        ? BAD_ITEMS[Math.floor(Math.random() * BAD_ITEMS.length)]
        : GOOD_ITEMS[Math.floor(Math.random() * GOOD_ITEMS.length)];

    const maxX = gameArea.offsetWidth - ITEM_SIZE - 20;
    const x    = Math.random() * maxX + 10;
    const fallDuration = getFallDuration() + (Math.random() - 0.5) * 600;

    const el = document.createElement('div');
    el.textContent = emoji;
    el.className   = 'falling-item select-none';
    el.style.cssText = `
        left: ${x}px;
        top: -${ITEM_SIZE}px;
        font-size: ${ITEM_SIZE}px;
        line-height: 1;
        position: absolute;
        cursor: pointer;
        user-select: none;
        transition: transform 0.1s ease, filter 0.1s ease;
    `;

    const startTime = performance.now();
    const item = { el, isBad, x, startTime, fallDuration, active: true };
    items.push(item);
    gameArea.appendChild(el);

    el.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!item.active || !isRunning || isPaused) return;
        handleClick(item);
    });

    // Hover effect
    el.addEventListener('mouseenter', () => el.style.transform = 'scale(1.2)');
    el.addEventListener('mouseleave', () => el.style.transform = 'scale(1)');
}

function handleClick(item) {
    item.active = false;
    const el = item.el;

    if (item.isBad) {
        // Show big X animation
        showHitEffect(el, '💥', false);
        gameOver();
    } else {
        score += 10;
        scoreDisplay.textContent = score;
        updateLevel();
        showHitEffect(el, '+10', true);
        setTimeout(() => el.remove(), 300);
    }
}

function showHitEffect(el, text, good) {
    const rect = el.getBoundingClientRect();
    const areaRect = gameArea.getBoundingClientRect();

    const fx = document.createElement('div');
    fx.textContent = text;
    fx.style.cssText = `
        position: absolute;
        left: ${parseInt(el.style.left) + ITEM_SIZE / 2}px;
        top: ${parseInt(el.style.top)}px;
        transform: translateX(-50%);
        font-size: ${good ? '1.1rem' : '2rem'};
        font-weight: bold;
        color: ${good ? '#4a7650' : '#c05f35'};
        pointer-events: none;
        z-index: 100;
        animation: hitAnim 0.6s ease forwards;
    `;
    gameArea.appendChild(fx);

    const style = document.createElement('style');
    style.textContent = `@keyframes hitAnim {
        0%   { opacity:1; transform: translateX(-50%) translateY(0) scale(1); }
        100% { opacity:0; transform: translateX(-50%) translateY(-40px) scale(1.5); }
    }`;
    document.head.appendChild(style);

    setTimeout(() => { fx.remove(); style.remove(); }, 700);
}

// ─── Animation loop ───────────────────────────────────────────────
function gameLoop(timestamp) {
    if (!isRunning || isPaused) return;

    const now = timestamp;

    items = items.filter(item => {
        if (!item.active) return false;
        const elapsed = now - item.startTime;
        const progress = elapsed / item.fallDuration;
        const y = -ITEM_SIZE + progress * (GAME_HEIGHT + ITEM_SIZE);
        item.el.style.top = `${y}px`;

        if (y > GAME_HEIGHT) {
            item.el.remove();
            return false;
        }
        return true;
    });

    animFrame = requestAnimationFrame(gameLoop);
}

// ─── Game control ─────────────────────────────────────────────────
function startGame() {
    // Clear state
    score = 0; level = 1; isRunning = true; isPaused = false;
    items.forEach(i => i.el.remove());
    items = [];
    scoreDisplay.textContent = '0';
    levelDisplay.textContent = '1';
    speedDisplay.textContent = 'Normal';

    // Hide overlays
    startOverlay.classList.add('hidden');
    gameoverOverlay.classList.add('hidden');
    pauseOverlay.classList.add('hidden');

    // Button states
    startBtn.classList.add('hidden');
    pauseBtn.classList.remove('hidden');

    // Start spawning
    clearInterval(spawnTimer);
    spawnTimer = setInterval(spawnItem, SPAWN_INTERVAL);
    spawnItem(); // immediate first spawn

    // Start animation loop
    cancelAnimationFrame(animFrame);
    animFrame = requestAnimationFrame(gameLoop);
}

function pauseGame() {
    if (!isRunning) return;
    isPaused = true;
    pauseOverlay.classList.remove('hidden');
    pauseBtn.textContent = '⏸ Paused';
}

function resumeGame() {
    if (!isRunning) return;
    isPaused = false;
    pauseOverlay.classList.add('hidden');
    pauseBtn.textContent = '⏸ Pause';
    // Restart fall timing for all active items
    const now = performance.now();
    items.forEach(item => {
        // Keep their current y position but reset startTime so they continue naturally
        const curY = parseFloat(item.el.style.top) || -ITEM_SIZE;
        const progressLeft = (GAME_HEIGHT - curY) / (GAME_HEIGHT + ITEM_SIZE);
        item.startTime = now - (item.fallDuration * (1 - progressLeft));
    });
    animFrame = requestAnimationFrame(gameLoop);
}

function gameOver() {
    isRunning = false;
    clearInterval(spawnTimer);
    cancelAnimationFrame(animFrame);

    finalScoreEl.textContent = score;
    gameoverOverlay.classList.remove('hidden');

    startBtn.classList.remove('hidden');
    pauseBtn.classList.add('hidden');

    // Remove all items
    setTimeout(() => {
        items.forEach(i => i.el.remove());
        items = [];
    }, 500);
}
</script>
@endpush
