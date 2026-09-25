// 1. KABOOM'U BAŞLAT
kaboom({
    width: 640, 
    height: 480,
    scale: 1.5,   
    background: [26, 26, 46], // #1a1a2e (Gece neon arka plan rengimiz)
});

// --- SPRITE (GÖRSEL) YÜKLEMELERİ ---
loadSprite("gamze_placeholder", "https://kaboomjs.com/sprites/bean.png"); 
loadSprite("dogancan_placeholder", "https://kaboomjs.com/sprites/ghosty.png"); 

// KANKA DİKKAT: Buraya kendi fotoğrafının adını gir! (örn: dogi_16bit.png veya user_photo_target.png)
// Eğer dosya yoksa geçici olarak hayalet yüklenir.
loadSprite("user_target", "user_photo_target.png", {
    error: () => loadSprite("user_target", "https://kaboomjs.com/sprites/ghosty.png")
});

// =================================================================
// ANA MENÜ SAHNESİ
// =================================================================
scene("menu", () => {
    add([
        text("GAMZE'S ADVENTURE", { size: 32 }),
        pos(width() / 2, 100),
        anchor("center"),
        color(233, 30, 99) // E91E63 (Neon Pembe)
    ]);

    // Menü Butonu Oluşturma Fonksiyonu
    function createButton(txt, p, action) {
        const btn = add([
            rect(350, 50, { radius: 8 }),
            pos(p),
            area(),
            scale(1),
            anchor("center"),
            color(50, 50, 80)
        ]);
        
        btn.add([
            text(txt, { size: 16 }),
            anchor("center"),
            color(255, 255, 255)
        ]);
        
        btn.onClick(action);
        
        btn.onHoverUpdate(() => {
            btn.color = rgb(233, 30, 99); // Üzerine gelince pembe olsun
            setCursor("pointer");
        });
        
        btn.onHoverEnd(() => {
            btn.color = rgb(50, 50, 80);
            setCursor("default");
        });
    }

    createButton("BÖLÜM 1 (RPG GİRİŞ)", vec2(width() / 2, 220), () => go("level1"));
    createButton("BÖLÜM 5 (WHACK-A-USER)", vec2(width() / 2, 300), () => go("level5"));
});

// =================================================================
// OYUN SAHNESİ (LEVEL 1: Başlangıç - RPG)
// =================================================================
scene("level1", () => {
    let isTalking = false;

    const player = add([
        sprite("gamze_placeholder"),
        pos(80, 80), 
        area(),      
        body(),      
        scale(1.5),
        "gamze_tag"  
    ]);

    const npc = add([
        sprite("dogancan_placeholder"),
        pos(300, 150),
        area(),
        scale(1.5),
        solid(), 
        "dogancan_tag" 
    ]);
    
    add([text("Dogancan", { size: 12 }), pos(300, 130)]);

    const SPEED = 200;

    onKeyDown("left", () => { if (!isTalking) player.move(-SPEED, 0); });
    onKeyDown("right", () => { if (!isTalking) player.move(SPEED, 0); });
    onKeyDown("up", () => { if (!isTalking) player.move(0, -SPEED); });
    onKeyDown("down", () => { if (!isTalking) player.move(0, SPEED); });

    const dialogBox = add([
        rect(width() - 40, 80), 
        pos(20, height() - 100), 
        color(0, 0, 0), 
        outline(2, [255, 255, 255]), 
        opacity(0), 
        fixed() 
    ]);

    const dialogText = add([
        text("", { size: 18, width: width() - 60 }), 
        pos(30, height() - 90),
        color(255, 255, 255),
        opacity(0), 
        fixed()
    ]);

    function showDialog(message) {
        isTalking = true; 
        dialogBox.opacity = 0.8; 
        dialogText.opacity = 1; 
        dialogText.text = message;
    }

    function hideDialog() {
        isTalking = false; 
        dialogBox.opacity = 0; 
        dialogText.opacity = 0; 
    }

    player.onCollide("dogancan_tag", () => {
        showDialog("Gamze: Aaa askim! Hadi Menuye donmek icin ESC'ye bas.");
    });

    onKeyPress("space", () => { if (isTalking) hideDialog(); });
    onKeyPress("escape", () => go("menu")); // Menüye dönme tuşu

    add([text("Hareket: YON TUSLARI\nMenü: ESC", { size: 12 }), pos(10, 10)]);
});

// =================================================================
// BÖLÜM 5: WHACK-A-USER (TOKMACIK OYUNU)
// =================================================================
scene("level5", () => {
    let score = 0;
    let lives = 3;
    let timeleft = 60;
    
    // Zorluk Çarpanları
    let stayTime = 1.2; // Hedefin ekranda kalma süresi
    let gapTime = 0.8;  // Yeni hedefin çıkma süresi boşluğu

    // UI (Arayüz)
    const scoreText = add([text("SKOR: 0", { size: 20 }), pos(20, 20)]);
    const livesText = add([text("HAK: ❤️❤️❤️", { size: 20 }), pos(20, 50)]);
    const timeText = add([text("SÜRE: 60", { size: 20 }), pos(width() - 150, 20)]);

    // Menüye Dönüş Bilgisi
    add([text("ESC: Menü", { size: 12 }), pos(width() - 120, 50)]);
    onKeyPress("escape", () => go("menu"));

    // Geri Sayım Sayacı
    loop(1, () => {
        if(timeleft > 0) {
            timeleft--;
            timeText.text = `SÜRE: ${timeleft}`;
        } else {
            go("gameover", score, "SÜRE BİTTİ!");
        }
    });

    // 3x3 Delik (Kemer) Grid Konumlarını Hazırla
    const holes = [];
    const startX = width() / 2 - 140;
    const startY = height() / 2 - 80;
    
    for(let row = 0; row < 3; row++) {
        for(let col = 0; col < 3; col++) {
            const x = startX + col * 140;
            const y = startY + row * 110;
            
            // Deliği (Arka planı) çiz
            add([
                rect(100, 100, { radius: 20 }),
                color(15, 15, 30),
                outline(4, rgb(255, 204, 128)), // Neon Mor/Turuncu Estetiği
                pos(x, y),
                anchor("center")
            ]);
            
            holes.push(vec2(x, y)); // Koordinatı hafızaya al
        }
    }

    // Hakları güncelleyen fonksiyon
    function updateLives() {
        let h = "";
        for(let i = 0; i < lives; i++) h += "❤️";
        livesText.text = `HAK: ${h}`;
    }

    // Ana Tokmak (Hedef Çıkarma) Döngüsü
    function popNextTarget() {
        if (lives <= 0 || timeleft <= 0) return; // Oyun bitmişse durdur

        // Rastgele bir delik seç
        const randomHole = choose(holes);
        
        // Hedefi yarat
        const target = add([
            sprite("user_target"), 
            pos(randomHole),
            anchor("center"),
            area(),
            scale(0), // Başlangıçta görünmez (Animasyon için)
            "target"
        ]);

        // Çıkış Animasyonu (Smooth Scale Up)
        target.onUpdate(() => {
            if (target.scale.x < 1.3) {
                target.scale.x += dt() * 8; // Büyüme hızı
                target.scale.y += dt() * 8;
            }
        });

        let isHit = false;

        // Hedefe Tıklanınca (Tokmak Vuruşu)
        target.onClick(() => {
            if (isHit) return;
            isHit = true;
            
            destroy(target); // Yok et
            score += 10;
            scoreText.text = `SKOR: ${score}`;
            
            // Patlama Efekti ve Titreşim
            addKaboom(target.pos);
            shake(3); 
            
            // ZORLUK SEVİYESİ ARTIŞI (Her 50 puanda hızlanır)
            if (score > 0 && score % 50 === 0) {
                stayTime = Math.max(0.4, stayTime - 0.15); // En az 0.4s kalsın
                gapTime = Math.max(0.2, gapTime - 0.1);   // En az 0.2s boşluk olsun
            }

            // Vurduktan sonra sıradakini bekle
            wait(gapTime, popNextTarget);
        });

        // Vuramazsa ve Süre Dolarsa (Kaçırdı)
        wait(stayTime, () => {
            if (!isHit && exists(target)) {
                destroy(target);
                lives--;
                updateLives();
                shake(10); // Hata yapınca ekranı sert salla
                
                if (lives > 0) {
                    wait(gapTime, popNextTarget); // Hayattaysa devam et
                } else {
                    go("gameover", score, "HAKKIN BİTTİ!");
                }
            }
        });
    }

    // Oyunu Başlat
    wait(1, popNextTarget);
});

// =================================================================
// OYUN SONU (GAME OVER) SAHNESİ
// =================================================================
scene("gameover", (finalScore, reason) => {
    add([
        text(`${reason}\n\nSKORUN: ${finalScore}`, { size: 32, align: "center" }),
        pos(width() / 2, height() / 2 - 50),
        anchor("center"),
        color(255, 255, 255)
    ]);

    const btn = add([
        rect(250, 50, { radius: 8 }),
        pos(width() / 2, height() / 2 + 80),
        area(),
        color(233, 30, 99),
        anchor("center")
    ]);
    
    btn.add([text("MENÜYE DÖN", { size: 16 }), anchor("center"), color(255, 255, 255)]);
    
    btn.onClick(() => go("menu"));
    
    btn.onHoverUpdate(() => { setCursor("pointer"); });
    btn.onHoverEnd(() => { setCursor("default"); });
});

// MOTORU ÇALIŞTIR VE MENÜYE GİT
go("menu");