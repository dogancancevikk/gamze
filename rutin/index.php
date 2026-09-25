<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamze Panel — DogiSoft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.65); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.4); }
        .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.08); }
        .glow-sky { box-shadow: 0 8px 32px rgba(14, 165, 233, 0.25); }
        .glow-purple { box-shadow: 0 8px 32px rgba(139, 92, 246, 0.25); }
        .glow-pink { box-shadow: 0 8px 32px rgba(236, 72, 153, 0.25); }
        .glow-green { box-shadow: 0 8px 32px rgba(16, 185, 129, 0.25); }
        .checked-done { background: linear-gradient(135deg, #ecfdf5, #d1fae5) !important; border-color: #6ee7b7 !important; }
        .checked-done .check-icon { opacity: 1; }
        .check-icon { opacity: 0; transition: opacity 0.3s; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-indigo-50 to-rose-50 min-h-screen">

    <div class="max-w-2xl mx-auto p-4 md:p-8 pb-16">

        <header class="flex items-center justify-between pt-6 mb-8">
            <div>
                <p class="text-sm text-slate-500 font-medium" id="greeting">Günaydın</p>
                <h1 class="text-3xl font-bold text-slate-800">Hoş Geldin, Gamze</h1>
            </div>
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-lg text-2xl border border-white/80">🌸</div>
        </header>

        <div class="glass rounded-2xl p-5 mb-8 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Bugün</p>
                <p class="text-lg font-bold text-slate-700" id="today-date">—</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Seri</p>
                <p class="text-lg font-bold text-indigo-600"><span id="streak-count">0</span> gün 🔥</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8">
            <a href="../index.html" class="card-hover glow-pink bg-gradient-to-br from-rose-400 to-pink-500 rounded-2xl p-5 text-white block">
                <i class="fa-solid fa-gamepad text-2xl mb-3 opacity-80"></i>
                <p class="font-bold text-sm">Macera Oyunu</p>
                <p class="text-xs text-rose-100 mt-1">Medusa'yı bul</p>
            </a>
            <a href="sesli_asistan.php" class="card-hover glow-sky bg-gradient-to-br from-sky-400 to-indigo-500 rounded-2xl p-5 text-white block">
                <i class="fa-solid fa-microphone-lines text-2xl mb-3 opacity-80"></i>
                <p class="font-bold text-sm">Sesli Koç</p>
                <p class="text-xs text-sky-100 mt-1">Konuş, dinle</p>
            </a>
            <a href="breathe_ai.php" class="card-hover glow-purple bg-gradient-to-br from-violet-400 to-purple-600 rounded-2xl p-5 text-white block">
                <i class="fa-solid fa-wind text-2xl mb-3 opacity-80"></i>
                <p class="font-bold text-sm">Panik Kalkanı</p>
                <p class="text-xs text-violet-100 mt-1">Nefes + AI destek</p>
            </a>
            <a href="breathe.php" class="card-hover glow-green bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl p-5 text-white block">
                <i class="fa-solid fa-spa text-2xl mb-3 opacity-80"></i>
                <p class="font-bold text-sm">Nefes Egzersizi</p>
                <p class="text-xs text-emerald-100 mt-1">4-7-8 tekniği</p>
            </a>
        </div>

        <div class="glass rounded-3xl p-6 md:p-8 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-slate-700 flex items-center">
                    <i class="fa-solid fa-pills text-indigo-400 mr-3"></i>Günlük Takviye Planın
                </h2>
                <span class="text-xs font-bold text-indigo-500 bg-indigo-50 px-3 py-1 rounded-full" id="supplement-progress">0/2</span>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <label class="supplement-item flex items-center p-5 bg-white rounded-2xl shadow-sm border border-slate-100 cursor-pointer transition card-hover" data-id="d3k2">
                    <input type="checkbox" class="supplement-check w-6 h-6 text-indigo-500 rounded-lg border-slate-300 focus:ring-indigo-300 sr-only">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fa-solid fa-sun text-indigo-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800">Ocean D3 K2</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tok karnına • 1 defa</p>
                    </div>
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl check-icon"></i>
                </label>

                <label class="supplement-item flex items-center p-5 bg-white rounded-2xl shadow-sm border border-slate-100 cursor-pointer transition card-hover" data-id="bactive">
                    <input type="checkbox" class="supplement-check w-6 h-6 text-indigo-500 rounded-lg border-slate-300 focus:ring-indigo-300 sr-only">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fa-solid fa-bolt text-amber-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800">B Active Trio</p>
                        <p class="text-xs text-slate-500 mt-0.5">Kahvaltıdan sonra</p>
                    </div>
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl check-icon"></i>
                </label>
            </div>
        </div>

        <div class="glass rounded-2xl p-5 text-center">
            <p class="text-sm text-slate-500 italic">"Sen yalnız değilsin. Her zaman buradayım."</p>
            <p class="text-xs text-slate-400 mt-2">— DogiSoft 2026</p>
        </div>

    </div>

    <script>
        const GREETINGS = {
            morning: ['Günaydın', 'Güzel bir sabah', 'Yeni gün, yeni enerji'],
            afternoon: ['İyi günler', 'Günün güzel geçsin'],
            evening: ['İyi akşamlar', 'Günün nasıl geçti?'],
            night: ['İyi geceler', 'Dinlenme vakti']
        };

        function getTimeGreeting() {
            const h = new Date().getHours();
            if (h < 12) return GREETINGS.morning[Math.floor(Math.random() * GREETINGS.morning.length)];
            if (h < 17) return GREETINGS.afternoon[Math.floor(Math.random() * GREETINGS.afternoon.length)];
            if (h < 21) return GREETINGS.evening[Math.floor(Math.random() * GREETINGS.evening.length)];
            return GREETINGS.night[Math.floor(Math.random() * GREETINGS.night.length)];
        }

        document.getElementById('greeting').innerText = getTimeGreeting();
        document.getElementById('today-date').innerText = new Date().toLocaleDateString('tr-TR', { weekday: 'long', day: 'numeric', month: 'long' });

        const STREAK_KEY = 'gamze_streak_v2';
        const SUPP_KEY = 'gamze_supplements_v2';

        function updateStreak() {
            const today = new Date().toDateString();
            let data = JSON.parse(localStorage.getItem(STREAK_KEY) || '{"count":0,"lastDate":""}');
            if (data.lastDate !== today) {
                const yesterday = new Date();
                yesterday.setDate(yesterday.getDate() - 1);
                if (data.lastDate === yesterday.toDateString()) data.count++;
                else if (data.lastDate !== today) data.count = 1;
                data.lastDate = today;
                localStorage.setItem(STREAK_KEY, JSON.stringify(data));
            }
            document.getElementById('streak-count').innerText = data.count;
        }

        function loadSupplements() {
            const today = new Date().toDateString();
            let data = JSON.parse(localStorage.getItem(SUPP_KEY) || '{}');
            if (data.date !== today) data = { date: today, items: {} };
            let done = 0;
            document.querySelectorAll('.supplement-item').forEach(item => {
                const id = item.dataset.id;
                const checked = !!data.items[id];
                item.querySelector('.supplement-check').checked = checked;
                item.classList.toggle('checked-done', checked);
                if (checked) done++;
            });
            document.getElementById('supplement-progress').innerText = done + '/2';
            return data;
        }

        function saveSupplements(data) {
            localStorage.setItem(SUPP_KEY, JSON.stringify(data));
            let done = Object.values(data.items).filter(Boolean).length;
            document.getElementById('supplement-progress').innerText = done + '/2';
        }

        let suppData = loadSupplements();
        updateStreak();

        document.querySelectorAll('.supplement-item').forEach(item => {
            item.addEventListener('click', () => {
                const id = item.dataset.id;
                const cb = item.querySelector('.supplement-check');
                cb.checked = !cb.checked;
                suppData.items[id] = cb.checked;
                item.classList.toggle('checked-done', cb.checked);
                saveSupplements(suppData);
            });
        });
    </script>
</body>
</html>
