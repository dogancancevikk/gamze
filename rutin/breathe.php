<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakinleşiyoruz</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; background-color: #1e293b; overflow: hidden; }
        
        .circle-container { display: flex; align-items: center; justify-content: center; height: 50vh; }
        
        .circle {
            width: 150px; height: 150px;
            background: radial-gradient(circle, #38bdf8 0%, #3b82f6 100%);
            border-radius: 50%;
            box-shadow: 0 0 50px rgba(56, 189, 248, 0.5);
            animation: breathe 19s infinite; /* 4 sn al, 7 sn tut, 8 sn ver = 19sn */
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 2rem; font-weight: bold;
        }
        
        @keyframes breathe {
            0% { transform: scale(1); box-shadow: 0 0 20px rgba(56, 189, 248, 0.3); }
            21% { transform: scale(2); box-shadow: 0 0 80px rgba(56, 189, 248, 0.8); } /* Inhale */
            58% { transform: scale(2); box-shadow: 0 0 80px rgba(56, 189, 248, 0.8); } /* Hold */
            100% { transform: scale(1); box-shadow: 0 0 20px rgba(56, 189, 248, 0.3); } /* Exhale */
        }
    </style>
</head>
<body class="text-white flex flex-col min-h-screen">
    
    <div class="p-6">
        <a href="index.php" class="text-slate-400 hover:text-white transition text-lg">&larr; Geri Dön</a>
    </div>

    <div class="flex-1 flex flex-col items-center justify-center -mt-10">
        <h1 class="text-3xl font-bold mb-2 text-sky-200" id="instruction">Hazırlan...</h1>
        <p class="text-slate-400 mb-12">Sadece daireyi takip et, güvendesin.</p>
        
        <div class="circle-container">
            <div class="circle" id="timer">4</div>
        </div>
    </div>

    <script>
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
        setInterval(breatheCycle, 19000); // Döngüyü sürekli tekrarla
    </script>
</body>
</html>