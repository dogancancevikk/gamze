<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakinleşiyoruz - Sesli Asistan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #0f172a; overflow-x: hidden; }
        
        .mic-btn { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .listening { animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; background-color: #ef4444 !important; }
        
        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 30px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        
        .chat-glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="text-white flex flex-col min-h-screen">
    
    <div class="p-6 flex items-center justify-between border-b border-white/10">
        <h1 class="text-xl font-bold text-sky-200">Sesli Destek Asistanı</h1>
        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white/5">🧘</div>
    </div>

    <div class="flex-1 max-w-xl mx-auto w-full p-6 pt-10 flex flex-col items-center justify-center">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-sky-100 mb-4" id="status-text">Seninle Konuşmaya Hazırım</h2>
            <p class="text-slate-400" id="transcription-text">Aşağıdaki butona bas ve bana nasıl hissettiğini söyle...</p>
        </div>

        <button id="mic-btn" class="mic-btn w-32 h-32 bg-sky-500 rounded-full flex items-center justify-center text-white text-5xl shadow-[0_0_40px_rgba(14,165,233,0.5)] mb-12">
            <i class="fa-solid fa-microphone"></i>
        </button>

        <div id="ai-response-container" class="w-full chat-glass rounded-3xl p-6 shadow-xl opacity-0 transition-opacity duration-500">
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-purple-500/20 flex items-center justify-center mr-3 mt-1">✨</div>
                <div class="flex-1">
                    <p class="text-slate-200 text-lg italic" id="ai-text">...</p>
                </div>
            </div>
        </div>

    </div>

    <script>
        const micBtn = document.getElementById('mic-btn');
        const statusText = document.getElementById('status-text');
        const transcriptionText = document.getElementById('transcription-text');
        const aiResponseContainer = document.getElementById('ai-response-container');
        const aiText = document.getElementById('ai-text');

        // Tarayıcı Ses Tanıma Kurulumu
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRecognition) {
            statusText.innerText = "Hata: Tarayıcın sesli asistanı desteklemiyor. Lütfen Chrome kullan.";
            micBtn.style.display = 'none';
        } else {
            const recognition = new SpeechRecognition();
            recognition.lang = 'tr-TR';
            recognition.interimResults = false;
            recognition.maxAlternatives = 1;

            let isListening = false;

            micBtn.addEventListener('click', () => {
                if (window.speechSynthesis.speaking) window.speechSynthesis.cancel(); // Varsa konuşmayı kes
                
                if (isListening) {
                    recognition.stop();
                } else {
                    recognition.start();
                }
            });

            recognition.onstart = function() {
                isListening = true;
                micBtn.classList.add('listening');
                micBtn.classList.remove('bg-sky-500');
                micBtn.innerHTML = '<i class="fa-solid fa-ear-listen"></i>';
                statusText.innerText = "Seni Dinliyorum...";
                transcriptionText.innerText = "Konuşabilirsin...";
                aiResponseContainer.classList.add('opacity-0');
            };

            recognition.onspeechend = function() {
                recognition.stop();
            };

            recognition.onresult = async function(event) {
                const transcript = event.results[0][0].transcript;
                transcriptionText.innerText = '"' + transcript + '"';
                statusText.innerText = "Düşünüyorum...";
                
                // Hostinger Backend'e Gönder
                await sendToGeminiHostinger(transcript);
            };

            recognition.onerror = function(event) {
                isListening = false;
                resetMicBtn();
                statusText.innerText = "Seni Duyamadım.";
                transcriptionText.innerText = "Lütfen tekrar butona basarak konuş.";
            };

            recognition.onend = function() {
                isListening = false;
                resetMicBtn();
            };

            function resetMicBtn() {
                micBtn.classList.remove('listening');
                micBtn.classList.add('bg-sky-500');
                micBtn.innerHTML = '<i class="fa-solid fa-microphone"></i>';
            }

            async function sendToGeminiHostinger(message) {
                try {
                    const response = await fetch('api_gemini.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json();
                    if (data.ai_response) {
                        aiText.innerText = data.ai_response;
                        statusText.innerText = "Cevap Veriyorum";
                        aiResponseContainer.classList.remove('opacity-0');
                        speakAIResponse(data.ai_response);
                    } else {
                        throw new Error("API Hatası");
                    }
                } catch (error) {
                    statusText.innerText = "Bağlantı Hatası";
                    aiText.innerText = "Şu an sunucuya erişemiyorum ama buradayım, derin nefes al.";
                    aiResponseContainer.classList.remove('opacity-0');
                    speakAIResponse("Şu an sunucuya erişemiyorum ama buradayım, derin nefes al.");
                }
            }

            function speakAIResponse(text) {
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'tr-TR';
                utterance.pitch = 1.1; 
                utterance.rate = 0.95; 

                const voices = window.speechSynthesis.getVoices();
                const turkishVoice = voices.find(voice => voice.lang === 'tr-TR' || voice.name.includes('Turkish'));
                if (turkishVoice) utterance.voice = turkishVoice;

                utterance.onend = function() {
                    statusText.innerText = "Seninle Konuşmaya Hazırım";
                };

                window.speechSynthesis.speak(utterance);
            }
        }
    </script>
</body>
</html>