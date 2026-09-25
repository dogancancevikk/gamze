<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakinleşiyoruz - v2.0 Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #0f172a; overflow-x: hidden; }
        
        /* Nefes Dairesi Animasyonu (Yavaşlatılmış) */
        .circle-container { display: flex; items-center; justify-center; height: 35vh; margin-bottom: 2rem; }
        .circle {
            width: 120px; height: 120px;
            background: radial-gradient(circle, #38bdf8 0%, #3b82f6 100%);
            border-radius: 50%;
            box-shadow: 0 0 40px rgba(56, 189, 248, 0.4);
            animation: breathe 19s infinite ease-in-out; /* 4-7-8 Algoritması */
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.5rem; font-weight: bold;
        }
        @keyframes breathe {
            0% { transform: scale(1); box-shadow: 0 0 20px rgba(56, 189, 248, 0.2); }
            21% { transform: scale(1.8); box-shadow: 0 0 60px rgba(56, 189, 248, 0.6); } /* Inhale */
            58% { transform: scale(1.8); box-shadow: 0 0 60px rgba(56, 189, 248, 0.6); } /* Hold */
            100% { transform: scale(1); box-shadow: 0 0 20px rgba(56, 189, 248, 0.2); } /* Exhale */
        }
        
        /* Glassmorphism Chat */
        .chat-glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
        
        /* Yükleniyor animasyonu */
        .dot-flashing { position: relative; width: 10px; height: 10px; border-radius: 5px; background-color: #38bdf8; animation: dot-flashing 1s infinite linear alternate; animation-delay: .5s; }
        .dot-flashing::before, .dot-flashing::after { content: ''; display: inline-block; position: absolute; top: 0; width: 10px; height: 10px; border-radius: 5px; background-color: #38bdf8; animation: dot-flashing 1s infinite linear alternate; }
        .dot-flashing::before { left: -15px; animation-delay: 0s; }
        .dot-flashing::after { left: 15px; animation-delay: 1s; }
        @keyframes dot-flashing { 0% { background-color: #38bdf8; } 50%, 100% { background-color: rgba(56, 189, 248, 0.2); } }
    </style>
</head>
<body class="text-white flex flex-col min-h-screen">
    
    <div class="p-6 flex items-center justify-between border-b border-white/10">
        <a href="index.php" class="text-slate-400 hover:text-white transition text-lg">&larr; Geri Dön</a>
        <h1 class="text-xl font-bold text-sky-200">Panik Atak Kalkanı Pro</h1>
        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white/5">🧘</div>
    </div>

    <div class="flex-1 max-w-xl mx-auto w-full p-6 pt-10">
        
        <div class="text-center mb-10">
            <p class="text-slate-400 mb-10">Sadece daireyi takip et, seninle beraber nefes alıyorum.</p>
            <div class="circle-container">
                <div class="circle" id="timer">...</div>
            </div>
            <h2 class="text-2xl font-bold text-sky-100 -mt-8" id="instruction">Hazırlan sevgilim...</h2>
        </div>

        <div class="chat-glass rounded-3xl p-6 shadow-xl">
            <h3 class="font-bold text-lg mb-4 text-slate-300 flex items-center">
                <i class="fa-solid fa-brain text-purple-400 mr-2"></i> Bana Nasıl Hissettiğini Anlat
            </h3>
            
            <div id="ai-response-container" class="mb-6 p-4 bg-white/5 rounded-2xl hidden transition-all duration-300">
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-purple-500/20 flex items-center justify-center mr-3 mt-1">✨</div>
                    <div class="flex-1">
                        <p class="text-slate-200 text-sm italic" id="ai-text">...</p>
                        <button onclick="speakAIResponse()" class="mt-2 text-xs text-purple-300 hover:text-purple-100 flex items-center">
                            <i class="fa-solid fa-volume-high mr-1"></i> Sesli Dinle (Gamze Modu)
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <input type="text" id="gamze-input" placeholder="Şu an kalbim çok hızlı atıyor..." class="flex-1 p-4 bg-white/5 rounded-full border border-white/10 text-sm focus:ring-1 focus:ring-sky-300 focus:outline-none placeholder:text-slate-600">
                <button onclick="askGeminiAI()" id="send-btn" class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center text-white shadow-lg transition hover:bg-sky-400">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
                <div id="loading-dots" class="hidden pl-4">
                    <div class="dot-flashing"></div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // 1. Nefes Egzersizi (4-7-8)
        const instruction = document.getElementById('instruction');
        const timer = document.getElementById('timer');
        
        function breatheCycle() {
            instruction.innerText = "Burnundan Nefes Al...";
            let count = 4; timer.innerText = count;
            let inhaleInterval = setInterval(() => { count--; if(count > 0) timer.innerText = count; }, 1000);

            setTimeout(() => {
                clearInterval(inhaleInterval);
                instruction.innerText = "Nefesini Tut...";
                count = 7; timer.innerText = count;
                let holdInterval = setInterval(() => { count--; if(count > 0) timer.innerText = count; }, 1000);

                setTimeout(() => {
                    clearInterval(holdInterval);
                    instruction.innerText = "Ağzından Yavaşça Ver...";
                    count = 8; timer.innerText = count;
                    let exhaleInterval = setInterval(() => { count--; if(count > 0) timer.innerText = count; }, 1000);

                    setTimeout(() => { clearInterval(exhaleInterval); }, 8000);
                }, 7000);
            }, 4000);
        }

        breatheCycle();
        setInterval(breatheCycle, 19000);

        // 2. Gemini AI Proxy Entegrasyonu
        async function askGeminiAI() {
            const inputField = document.getElementById('gamze-input');
            const sendBtn = document.getElementById('send-btn');
            const loadingDots = document.getElementById('loading-dots');
            const responseContainer = document.getElementById('ai-response-container');
            const aiText = document.getElementById('ai-text');
            const message = inputField.value;

            if (!message) return;

            // UI'ı "Yükleniyor" moduna al
            inputField.disabled = true;
            sendBtn.classList.add('hidden');
            loadingDots.classList.remove('hidden');
            responseContainer.classList.remove('hidden');
            aiText.innerText = "Bağlantı kuruluyor sevgilim...";

            try {
                // Backend'deki PHP köprüsüne istek at (Güvenli yöntem)
                const response = await fetch('api_gemini.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                if (data.ai_response) {
                    aiText.innerText = data.ai_response;
                } else if (data.error) {
                    aiText.innerText = "Şu an bağlantı kuramıyorum ama buradayım, derinden nefes al sevgilim.";
                    console.error("API Hatası:", data.details);
                }
            } catch (error) {
                aiText.innerText = "Bir kısa devre oldu ama ben yanındayım. Derin bir nefes al, Joe mırlıyor.";
                console.error("Fetch Hatası:", error);
            } finally {
                // UI'ı eski haline getir
                inputField.disabled = false;
                inputField.value = '';
                sendBtn.classList.remove('hidden');
                loadingDots.classList.add('hidden');
            }
        }

        // 3. Vanilla JS Text-to-Speech (Sesli Konuşma API)
        function speakAIResponse() {
            const textToSpeak = document.getElementById('ai-text').innerText;
            if (!textToSpeak || textToSpeak === "...") return;

            // Eğer halihazırda konuşuyorsa durdur
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }

            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            utterance.lang = 'tr-TR'; // Türkçe ses
            utterance.pitch = 1.1; // Hafif daha ince, kadın sesi hissi
            utterance.rate = 0.9; // Hafif yavaş, sakinleştirici

            // Tarayıcıdaki Türkçe sesleri bulup atama (Daha doğal ses için)
            const voices = window.speechSynthesis.getVoices();
            const turkishVoice = voices.find(voice => voice.lang === 'tr-TR' || voice.name.includes('Turkish'));
            if (turkishVoice) {
                utterance.voice = turkishVoice;
            }

            window.speechSynthesis.speak(utterance);
        }
    </script>
</body>
</html>