<!DOCTYPE html>

<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
<title>Gamze's Adventure: The Ultimate Dogi Edition</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
<style>
html { height: 100%; -webkit-text-size-adjust: 100%; }
body {
    margin: 0; padding: 0; min-height: 100%; min-height: 100dvh;
    background-color: #1a1a2e; overflow: hidden;
    font-family: 'Press Start 2P', cursive; user-select: none; touch-action: none;
    padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
    box-sizing: border-box;
}

    #orientation-warning {
        display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background-color: #000; color: #E91E63; z-index: 99999;
        flex-direction: column; justify-content: center; align-items: center; text-align: center;
        font-size: 14px; line-height: 2; padding: 20px; box-sizing: border-box;
    }
    .rotate-icon { font-size: 40px; margin-bottom: 20px; animation: spin 2s linear infinite; }
    @keyframes spin { 100% { transform: rotate(90deg); } }

    @media screen and (orientation: portrait) {
        #orientation-warning { display: flex; }
        #intro-screen, #gameCanvas, #mobile-controls, #game-ui, #dialog-overlay, #level4-dialog-container, #game-ui-level5, #millionaire-screen { display: none !important; }
    }

    #intro-screen {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; height: 100dvh;
        background: #000; display: flex; flex-direction: column; justify-content: center; align-items: center;
        z-index: 20; transition: opacity 1s ease-out;
        padding: max(16px, env(safe-area-inset-top)) 16px max(20px, env(safe-area-inset-bottom));
        box-sizing: border-box; overflow-y: auto; -webkit-overflow-scrolling: touch;
    }
    .logo-circle { width: 100px; height: 100px; border: 5px solid #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 20px auto; color: white; box-shadow: 0 0 25px rgba(255, 255, 255, 0.8); }
    .studio-name { font-size: 28px; letter-spacing: 4px; margin-bottom: 15px; color: white; text-transform: uppercase; }
    
    #start-button { padding: 20px 30px; font-family: 'Press Start 2P', cursive; font-size: 16px; background: #d32f2f; color: white; border: 4px solid #fff; cursor: pointer; animation: blink 1s infinite; margin-bottom: 15px; width: min(300px, calc(100vw - 40px)); max-width: 100%; box-sizing: border-box; touch-action: manipulation; min-height: 48px; -webkit-tap-highlight-color: transparent; }
    .test-btn { padding: 12px 16px; font-family: 'Press Start 2P', cursive; font-size: 10px; background: #333; color: #ccc; border: 2px solid #555; cursor: pointer; margin-bottom: 8px; width: min(280px, calc(100vw - 40px)); max-width: 100%; box-sizing: border-box; touch-action: manipulation; min-height: 44px; -webkit-tap-highlight-color: transparent; }
    
    @keyframes blink { 50% { opacity: 0.7; } }
    
    #dialog-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); display: none; z-index: 100; justify-content: center; align-items: center; }
    #dialog-box { position: relative; width: 90%; max-width: 700px; background: rgba(20, 20, 35, 0.9); border: 2px solid #4a4a6a; border-radius: 15px; padding: 25px; color: white; display: flex; animation: slideUp 0.4s ease-out; z-index: 2; }
    #character-portrait { width: 90px; height: 90px; background: #222; border: 2px solid #fff; margin-right: 25px; flex-shrink: 0; border-radius: 8px; overflow: hidden; }
    #portrait-img { width: 100%; height: 100%; object-fit: cover; image-rendering: pixelated; }
    .dialog-content { flex-grow: 1; }
    #dialog-text { font-size: 12px; line-height: 1.6; min-height: 60px; }
    #next-btn { align-self: flex-end; background: transparent; color: #00e676; border: 2px solid #00e676; padding: 8px 15px; cursor: pointer; margin-top: 10px; font-size: 10px; }

    canvas#gameCanvas { display: block; background-color: #16213e; }
    #game-ui { position: absolute; top: 10px; left: 10px; color: white; font-size: 12px; display: none; z-index: 10; }
    
    #millionaire-screen {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; height: 100dvh;
        background: radial-gradient(circle, #1a1a4e 0%, #050510 100%);
        display: none; flex-direction: column; align-items: center; justify-content: flex-start;
        z-index: 40; color: white; overflow-y: auto; -webkit-overflow-scrolling: touch;
        padding: max(12px, env(safe-area-inset-top)) 12px max(16px, env(safe-area-inset-bottom));
        box-sizing: border-box;
    }
    .mil-header { text-align: center; margin-bottom: 12px; flex-shrink: 0; }
    .mil-portrait-frame {
        width: clamp(80px, 18vw, 140px); height: clamp(80px, 18vw, 140px);
        border: 4px solid #7b1fa2; border-radius: 50%;
        overflow: hidden; box-shadow: 0 0 30px #7b1fa2; margin: 0 auto 12px; background: #000;
    }
    .mil-question-box {
        width: 100%; max-width: 800px; background: rgba(0,0,0,0.85);
        border: 2px solid #3f51b5; padding: clamp(14px, 3vw, 25px); text-align: center;
        font-size: clamp(9px, 2.5vw, 14px); line-height: 1.6; margin-bottom: 16px;
        clip-path: polygon(5% 0%, 95% 0%, 100% 50%, 95% 100%, 5% 100%, 0% 50%);
        box-sizing: border-box;
    }
    .mil-options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(8px, 2vw, 20px); width: 100%; max-width: 800px; }
    .mil-opt {
        background: rgba(10, 10, 30, 0.9); border: 2px solid #3f51b5; padding: clamp(10px, 2.5vw, 18px);
        font-size: clamp(7px, 2vw, 11px); cursor: pointer; transition: all 0.3s;
        clip-path: polygon(10% 0%, 90% 0%, 100% 50%, 90% 100%, 10% 100%, 0% 50%);
        display: flex; align-items: center; min-height: 44px;
        touch-action: manipulation; -webkit-tap-highlight-color: transparent;
        box-sizing: border-box; line-height: 1.5;
    }
    .mil-opt:hover { background: #3f51b5; transform: scale(1.03); }
    .mil-opt:active { transform: scale(0.98); }
    .mil-score-line { margin-top: 16px; font-size: clamp(9px, 2vw, 12px); color: #00e676; flex-shrink: 0; }
    .mil-back-link {
        display: inline-block; margin-top: 12px; font-size: 8px; color: #E91E63;
        text-decoration: none; touch-action: manipulation; padding: 8px 12px;
    }

    @media (max-height: 420px) and (orientation: landscape) {
        .mil-portrait-frame { width: 64px; height: 64px; margin-bottom: 6px; }
        .mil-question-box { margin-bottom: 10px; padding: 10px; }
        .mil-options-grid { gap: 8px; }
        .mil-opt { padding: 8px; min-height: 40px; }
    }

    @media (max-width: 520px) {
        .mil-options-grid { grid-template-columns: 1fr; gap: 10px; }
    }
    .mil-opt.correct { background: #2e7d32 !important; border-color: #00e676 !important; animation: blink 0.3s 4; }
    .mil-opt.wrong { background: #c62828 !important; border-color: #ff1744 !important; }
    .mil-prefix { color: #ffab40; margin-right: 12px; }

    #mobile-controls { position: absolute; bottom: 10px; width: 100%; height: 80px; display: none; z-index: 10; }
    .control-btn { position: absolute; width: 60px; height: 60px; background: rgba(255,255,255,0.2); border: 2px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; }
    #btn-left { left: 20px; bottom: 10px; } #btn-right { left: 100px; bottom: 10px; } #btn-jump { right: 20px; bottom: 10px; }

    #level4-dialog-container {
        position: absolute; bottom: 5%; left: 50%; transform: translateX(-50%); width: 90%; max-width: 800px;
        background: rgba(20, 20, 35, 0.9); border: 3px solid #E91E63; border-radius: 12px; padding: 20px;
        color: #fff; z-index: 15; display: none; opacity: 0; transition: opacity 2s;
    }
    .level4-portrait { width: 70px; height: 70px; border: 2px solid #E91E63; margin-right: 15px; image-rendering: pixelated; }
    #game-ui-level5 { position: absolute; top: 10px; left: 10px; color: white; z-index: 10; display: none; }
</style>
</head>
<body>

<div id="orientation-warning">
    <div class="rotate-icon">↺</div>
    <div>LÜTFEN TELEFONU<br>YATAY ÇEVİR AŞKIM</div>
</div>

<audio id="music-intro" src="sound.mp3" loop></audio>
<audio id="music-game" src="https://opengameart.org/sites/default/files/Rolemusic_-_PL_-_04_-_The_White_Kitty.mp3" loop></audio> 
<audio id="music-level2" src="music-level2.mp3" loop></audio>
<audio id="music-level3" src="duygusal.mp3" loop></audio>
<audio id="music-level4" src="sad2.mp3" loop></audio> 
<audio id="music-level5" src="https://opengameart.org/sites/default/files/Rolemusic_-_PL_-_04_-_The_White_Kitty.mp3" loop></audio>
<audio id="music-millionaire" src="milyoner.mp3" loop></audio>

<audio id="sfx-meow" src="cat.wav"></audio> 
<audio id="sfx-engine" src="engine.mp3" loop></audio> 
<audio id="sfx-kiss" src="kiss.mp3"></audio>
<audio id="sfx-correct" src="https://raw.githubusercontent.com/ArunMichaelTarigan/Millionaire-Quiz-Game/master/assets/audio/correct_answer.mp3"></audio>
<audio id="sfx-wrong" src="https://raw.githubusercontent.com/ArunMichaelTarigan/Millionaire-Quiz-Game/master/assets/audio/wrong_answer.mp3"></audio>
<audio id="sfx-stomp" src="https://opengameart.org/sites/default/files/hit.wav"></audio>

<div id="intro-screen">
    <button id="start-button">BAŞLAT (SESLİ)</button>
    <button id="test-millionaire-btn" class="test-btn" style="border-color:#7b1fa2; color:#7b1fa2;">BÖLÜM 6 (MİLYONER TEST)</button>
    <a href="index.html" class="test-btn" style="display:block;text-align:center;text-decoration:none;border-color:#E91E63;color:#E91E63;">← ANA OYUNA DÖN</a>
    <div id="logo-area" style="display:none; text-align:center; margin-top: 30px;">
        <div class="logo-circle">DP</div>
        <div class="studio-name">DogiPixel</div>
    </div>
</div>

<div id="millionaire-screen">
    <div class="mil-header">
        <div class="mil-portrait-frame"><img id="mil-dogi-img" src="dogi_16bit.png" style="width:100%; height:100%; object-fit:cover; image-rendering:pixelated;"></div>
        <div style="font-size:10px; color:#ffab40; letter-spacing:2px;">KİM 500 MİLYON İSTER: DOGI ÖZEL</div>
    </div>
    <div class="mil-question-box" id="mil-q-text">Soru yükleniyor...</div>
    <div class="mil-options-grid">
        <div class="mil-opt" data-idx="0"><span class="mil-prefix">A:</span><span id="opt0">...</span></div>
        <div class="mil-opt" data-idx="1"><span class="mil-prefix">B:</span><span id="opt1">...</span></div>
        <div class="mil-opt" data-idx="2"><span class="mil-prefix">C:</span><span id="opt2">...</span></div>
        <div class="mil-opt" data-idx="3"><span class="mil-prefix">D:</span><span id="opt3">...</span></div>
    </div>
    <div class="mil-score-line">DERECE: <span id="mil-current-q">1</span>/10</div>
    <a href="index.html" class="mil-back-link">← ANA OYUNA DÖN</a>
</div>

<div id="dialog-overlay">
    <canvas id="dialog-canvas"></canvas> 
    <div id="dialog-box">
        <div id="character-portrait"><img id="portrait-img" src=""></div>
        <div class="dialog-content">
            <div class="char-name" id="char-name" style="color:#00e676; font-size:12px; margin-bottom:10px;"></div>
            <div id="dialog-text"></div>
            <button id="next-btn">DEVAM ▼</button>
        </div>
    </div>
</div>

<div id="game-ui">BÖLÜM: <span id="level-indicator">1</span> | MESAFE: <span id="distance-meter">0m</span></div>
<div id="game-ui-level5">
    <div class="ui-hearts">HAK: <span id="hearts-indicator">❤️❤️❤️</span></div>
    <div class="ui-score-lvl5">SKOR: <span id="score-indicator-lvl5">0</span></div>
</div>
<canvas id="gameCanvas"></canvas>

<div id="mobile-controls">
    <div id="btn-left" class="control-btn">←</div>
    <div id="btn-right" class="control-btn">→</div>
    <div id="btn-jump" class="control-btn">A</div>
</div>

<div id="level4-dialog-container">
    <div style="display:flex; align-items:center;">
        <img class="level4-portrait" src="dogi_16bit.png">
        <div id="ai-quote-text" style="font-size:11px; line-height:1.6;"></div>
    </div>
</div>

<div style="display:none;">
    <img id="img-gamze-head" src="gamze_head.png">
    <img id="img-medusa" src="medusa.png">
    <img id="img-enemy" src="enemy.png">
    <img id="img-car" src="car.png">
    <img id="img-yenikoy" src="background-yenikoy.png"> 
    <img id="img-user-target" src="dogi_16bit.png"> 
</div>

<script>
    const canvas = document.getElementById('gameCanvas');
    const ctx = canvas.getContext('2d');
    const dialogCanvas = document.getElementById('dialog-canvas');
    
    const imgHead = document.getElementById('img-gamze-head');
    const sfxCorrect = document.getElementById('sfx-correct');
    const sfxWrong = document.getElementById('sfx-wrong');
    const musicMillionaire = document.getElementById('music-millionaire');

    let gameState = 'INTRO';
    let currentLevel = 1;
    let cameraX = 0;
    let groundLevel = 0;
    let levelLength = 6000;

    const milQuestions = [
        { q: "Dogi'nin dünyada en sevdiği yemek hangisidir?", a: ["Lahmacun", "İskender", "Menemen", "Mantı"], correct: 1 },
        { q: "Kendi aranızdaki o özel lakap ikilisi hangisidir?", a: ["Canım-Gülüm", "Dogican-Gamz", "Aşkım-Bebek", "Paşam-Hatun"], correct: 1 },
        { q: "Dogi'nin 'Benim Marşım' dediği o efsane şarkı?", a: ["Ride It", "Starboy", "Tsubasa", "Rolling"], correct: 0 },
        { q: "Dogi sabah gözünü açınca ilk neye elini atar?", a: ["Kahve", "Sigara", "Telefon", "Kumanda"], correct: 2 },
        { q: "Gamze, Dogi'nin en çok neresiyle dalga geçer?", a: ["Saçları", "Göbeği", "El baş parmağı", "Boyu"], correct: 2 },
        { q: "Dogi'nin hayallerini süsleyen o büyük hedef?", a: ["Pilot olmak", "Kendi yazılım şirketini kurmak", "Galler'e yerleşmek", "Emlak kralı olmak"], correct: 1 },
        { q: "Dogi dünyada kendini en huzurlu nerede hisseder?", a: ["Audi A5'in içi", "Gamze'nin evi", "Spor salonu", "Ofis"], correct: 1 },
        { q: "Dogi'nin boyu tam olarak kaçtır?", a: ["165 cm", "168 cm", "170 cm", "175 cm"], correct: 2 },
        { q: "Yazılım dışında Dogi'nin gizli tutkusu?", a: ["Müzik", "Yemek yapmak", "Futbol", "Resim"], correct: 0 },
        { q: "Dogi'ye göre onu o yapan en karakteristik özellik?", a: ["İnadı", "Zekası", "Sabrı", "Yakışıklılığı"], correct: 1 }
    ];
    let currentMilIdx = 0;
    let milCanClick = true;

    function getViewportSize() {
        const vv = window.visualViewport;
        return {
            w: Math.round(vv ? vv.width : window.innerWidth),
            h: Math.round(vv ? vv.height : window.innerHeight)
        };
    }

    function resize() {
        const { w, h } = getViewportSize();
        if (w <= h && /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent)) return;
        canvas.width = w;
        canvas.height = h;
        groundLevel = canvas.height - Math.max(60, h * 0.12);
    }
    window.addEventListener('resize', resize);
    window.addEventListener('orientationchange', () => setTimeout(resize, 150));
    if (window.visualViewport) window.visualViewport.addEventListener('resize', resize);

    document.getElementById('start-button').addEventListener('click', () => {
        document.getElementById('intro-screen').style.display = 'none';
        document.getElementById('music-intro').play().catch(()=>{});
        startLevel1();
    });

    document.getElementById('test-millionaire-btn').addEventListener('click', () => {
        document.getElementById('intro-screen').style.display = 'none';
        startLevel6();
    });

    function startLevel1() {
        currentLevel = 1; gameState = 'GAME'; setupLevel(6000);
        document.getElementById('game-ui').style.display = 'block';
        requestAnimationFrame(gameLoop);
    }

    function startLevel6() {
        gameState = 'MILLIONAIRE';
        currentLevel = 6;
        currentMilIdx = 0;
        document.getElementById('game-ui').style.display = 'none';
        document.getElementById('millionaire-screen').style.display = 'flex';
        document.getElementById('music-game').pause();
        document.getElementById('music-intro').pause();
        musicMillionaire.currentTime = 0;
        musicMillionaire.play().catch(()=>{});
        showMilQuestion();
    }

    function showMilQuestion() {
        const q = milQuestions[currentMilIdx];
        document.getElementById('mil-q-text').innerText = q.q;
        document.getElementById('mil-current-q').innerText = currentMilIdx + 1;
        milCanClick = true;
        for(let i=0; i<4; i++) {
            const opt = document.getElementById('opt'+i);
            opt.parentElement.className = 'mil-opt';
            opt.innerText = q.a[i];
        }
    }

    function checkMilAnswer(idx) {
        if(!milCanClick) return;
        milCanClick = false;
        const q = milQuestions[currentMilIdx];
        const items = document.querySelectorAll('.mil-opt');
        
        if(idx === q.correct) {
            items[idx].classList.add('correct');
            sfxCorrect.currentTime = 0;
            sfxCorrect.play().catch(()=>{});
            setTimeout(() => {
                currentMilIdx++;
                if(currentMilIdx < milQuestions.length) showMilQuestion();
                else finishMillionaire();
            }, 2000);
        } else {
            items[idx].classList.add('wrong');
            items[q.correct].classList.add('correct');
            sfxWrong.currentTime = 0;
            sfxWrong.play().catch(()=>{});
            setTimeout(() => {
                alert("Yanlış cevap. Baştan başlıyoruz...");
                currentMilIdx = 0;
                showMilQuestion();
            }, 2500);
        }
    }

    function finishMillionaire() {
        document.getElementById('millionaire-screen').style.display = 'none';
        musicMillionaire.pause();
        try {
            const key = 'gamze_save_v2';
            const d = JSON.parse(localStorage.getItem(key) || '{}');
            d.level6 = true;
            if (!d.achievements) d.achievements = [];
            if (!d.achievements.includes('millionaire')) d.achievements.push('millionaire');
            d.level7 = true;
            localStorage.setItem(key, JSON.stringify(d));
        } catch(e) {}
        alert("Tebrikler! Dogi'yi en iyi sen tanıyorsun.");
        startLevel4(); 
    }

    let player = { x: 100, y: 0, w: 40, h: 60, vx: 0, vy: 0, grounded: false };
    let enemies = [];
    const gravity = 0.6;
    const friction = 0.8;
    const keys = {};

    function setupLevel(len) {
        levelLength = len;
        player.y = groundLevel - player.h;
        enemies = [];
        for(let i=0; i<10; i++) enemies.push({x: 1000 + i*600, y: groundLevel-40, w: 40, h: 40, dead: false});
    }

    function gameLoop() {
        if(gameState === 'GAME') {
            if(keys['ArrowRight'] || keys['KeyD']) player.vx += 1;
            if(keys['ArrowLeft'] || keys['KeyA']) player.vx -= 1;
            player.vx *= friction; player.vy += gravity;
            player.x += player.vx; player.y += player.vy;
            if(player.y > groundLevel - player.h) { player.y = groundLevel - player.h; player.vy = 0; player.grounded = true; }
            cameraX = player.x - 100;
            if(player.x > levelLength) {
                if(currentLevel === 1) startLevel6();
            }
        }
        draw();
        if(gameState !== 'INTRO' && gameState !== 'MILLIONAIRE') requestAnimationFrame(gameLoop);
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if(gameState === 'MILLIONAIRE' || gameState === 'LEVEL4') return;
        ctx.save();
        ctx.translate(-cameraX, 0);
        ctx.fillStyle = '#2e7d32';
        ctx.fillRect(cameraX, groundLevel, canvas.width, 100);
        if(imgHead.complete) ctx.drawImage(imgHead, player.x, player.y, 40, 40);
        else { ctx.fillStyle = 'pink'; ctx.fillRect(player.x, player.y, 40, 40); }
        enemies.forEach(e => {
            if(!e.dead) { ctx.fillStyle = 'red'; ctx.fillRect(e.x, e.y, e.w, e.h); }
        });
        ctx.restore();
    }

    const finalQuotes = [
        "Sen benim kadınımsın, benim yörüngemde olduğun sürece güvendesin bebeğim. Arkana yaslan ve bana güven.",
        "Benim yanım senin en güvenli limanın. O güzel kafanı hiçbir şeye takma, her şeyi ben hallediyorum.",
        "Bu hayatta ipler benim elimde, sen sadece yanımda yürümenin keyfini çıkar. Seni seviyorum."
    ];

    function startLevel4() {
        gameState = 'LEVEL4';
        document.getElementById('gameCanvas').style.display = 'none';
        document.getElementById('level4-dialog-container').style.display = 'block';
        document.getElementById('level4-dialog-container').style.opacity = 1;
        document.getElementById('music-level4').play().catch(()=>{});
        
        const q = finalQuotes[Math.floor(Math.random()*finalQuotes.length)];
        let i = 0;
        const txtBox = document.getElementById('ai-quote-text');
        function type() {
            if(i < q.length) {
                txtBox.innerHTML += q.charAt(i);
                i++; setTimeout(type, 50);
            }
        }
        type();
    }

    window.addEventListener('keydown', e => keys[e.code] = true);
    window.addEventListener('keyup', e => keys[e.code] = false);

    document.querySelectorAll('.mil-opt').forEach(opt => {
        const idx = parseInt(opt.dataset.idx, 10);
        const handler = () => checkMilAnswer(idx);
        opt.addEventListener('touchend', e => { e.preventDefault(); handler(); }, { passive: false });
        opt.addEventListener('click', handler);
    });

    resize();
</script>
</body>
</html>