(() => {
  const NS = "gmonlinevbm3nd6sa8";
  const KEY = "eade82d382f1c3e82303ec5c19fdcbb354cfc81e030972940ad42dfba1c19a33";
  const ENDPOINT = `https://mantledb.sh/v2/${NS}/hits/recent`;
  const MAX_HITS = 160;
  const DEDUPE_MS = 45000;

  const BOT_RULES = [
    [/googlebot|google-inspection|adsbot-google|mediapartners-google/i, "Google"],
    [/bingbot|msnbot|adidxbot/i, "Bing"],
    [/yandex(bot|images|mobile)?/i, "Yandex"],
    [/baiduspider/i, "Baidu"],
    [/duckduckbot/i, "DuckDuckGo"],
    [/facebookexternalhit|facebot|meta-externalagent/i, "Meta"],
    [/twitterbot|x\.com/i, "X/Twitter"],
    [/linkedinbot/i, "LinkedIn"],
    [/slackbot|slack-img/i, "Slack"],
    [/discordbot/i, "Discord"],
    [/telegrambot/i, "Telegram"],
    [/whatsapp/i, "WhatsApp"],
    [/applebot/i, "Apple"],
    [/semrush|ahrefs|mj12bot|dotbot|petalbot|bytespider|gptbot|claudebot|amazonbot|chatgpt|ccbot|dataforseo|screaming frog/i, "Crawler"],
    [/bot|crawler|spider|headless|preview|pingdom|uptimerobot|statuscake/i, "Bot"]
  ];

  function botInfo(ua) {
    for (const [re, name] of BOT_RULES) {
      if (re.test(ua)) return { bot: true, botName: name };
    }
    if (navigator.webdriver) return { bot: true, botName: "WebDriver" };
    return { bot: false, botName: null };
  }

  function deviceProfile(ua) {
    const u = ua || "";
    const touch =
      (navigator.maxTouchPoints || 0) > 0 ||
      (window.matchMedia && matchMedia("(pointer: coarse)").matches);
    const w = Math.min(screen.width || 0, screen.height || 0);
    const h = Math.max(screen.width || 0, screen.height || 0);

    let form = "pc";
    if (/iPad|Tablet|Kindle|Silk|PlayBook/i.test(u)) form = "tablet";
    else if (/Mobi|Android.+Mobile|iPhone|iPod|Windows Phone|webOS|BlackBerry/i.test(u)) form = "phone";
    else if (touch && w > 0 && w <= 820) form = w >= 600 ? "tablet" : "phone";
    else if (touch && w > 820) form = "tablet";

    let os = "Diğer";
    if (/Windows NT/i.test(u)) os = "Windows";
    else if (/Android/i.test(u)) os = "Android";
    else if (/iPhone|iPad|iPod/i.test(u)) os = "iOS";
    else if (/Mac OS X|Macintosh/i.test(u)) os = touch ? "iPadOS/macOS" : "macOS";
    else if (/CrOS/i.test(u)) os = "ChromeOS";
    else if (/Linux/i.test(u)) os = "Linux";

    let browser = "Diğer";
    if (/Edg\//i.test(u)) browser = "Edge";
    else if (/OPR\/|Opera/i.test(u)) browser = "Opera";
    else if (/SamsungBrowser/i.test(u)) browser = "Samsung";
    else if (/Firefox\//i.test(u)) browser = "Firefox";
    else if (/CriOS/i.test(u)) browser = "Chrome iOS";
    else if (/FxiOS/i.test(u)) browser = "Firefox iOS";
    else if (/Chrome\//i.test(u) && !/Edg\//i.test(u)) browser = "Chrome";
    else if (/Safari\//i.test(u) && !/Chrome\//i.test(u) && !/CriOS/i.test(u)) browser = "Safari";

    let model = "";
    const iphone = u.match(/iPhone/);
    const ipad = u.match(/iPad/);
    if (iphone) model = "iPhone";
    else if (ipad) model = "iPad";
    else {
      const and = u.match(/Android [^;]*;\s*([^)]+)\)/i);
      if (and && and[1] && !/wv|Browser/i.test(and[1])) model = and[1].trim().slice(0, 40);
    }

    return {
      d: form,
      os,
      br: browser,
      model: model.slice(0, 40),
      touch: !!touch,
      dpr: Number(window.devicePixelRatio || 1),
      vw: window.innerWidth || 0,
      vh: window.innerHeight || 0,
      ori:
        screen.orientation && screen.orientation.type
          ? screen.orientation.type
          : window.innerWidth >= window.innerHeight
            ? "landscape"
            : "portrait",
      net: (() => {
        try {
          const c = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
          return c ? String(c.effectiveType || c.type || "").slice(0, 16) : "";
        } catch {
          return "";
        }
      })(),
      mem: navigator.deviceMemory || null,
      cores: navigator.hardwareConcurrency || null,
      plat: String(navigator.platform || "").slice(0, 40)
    };
  }

  function sid() {
    try {
      const k = "gm_an_sid";
      let v = sessionStorage.getItem(k);
      if (!v) {
        v = Math.random().toString(36).slice(2) + Date.now().toString(36);
        sessionStorage.setItem(k, v);
      }
      return v;
    } catch {
      return "nosess";
    }
  }

  function vid() {
    try {
      const k = "gm_an_vid";
      let v = localStorage.getItem(k);
      if (!v) {
        v = Math.random().toString(36).slice(2) + Date.now().toString(36);
        localStorage.setItem(k, v);
      }
      return v;
    } catch {
      return "novid";
    }
  }

  function dedupeKey(path) {
    return `gm_an_last:${path}`;
  }

  function shouldSkip(path) {
    try {
      const raw = sessionStorage.getItem(dedupeKey(path));
      if (!raw) return false;
      return Date.now() - Number(raw) < DEDUPE_MS;
    } catch {
      return false;
    }
  }

  function markSent(path) {
    try {
      sessionStorage.setItem(dedupeKey(path), String(Date.now()));
    } catch {}
  }

  async function geoSoft() {
    try {
      const ctrl = new AbortController();
      const t = setTimeout(() => ctrl.abort(), 2500);
      const r = await fetch("https://get.geojs.io/v1/ip/geo.json", {
        signal: ctrl.signal,
        cache: "no-store"
      });
      clearTimeout(t);
      if (!r.ok) return {};
      const j = await r.json();
      return {
        c: j.country_code || j.country || "",
        ci: j.city || "",
        o: j.organization || j.org || "",
        region: j.region || j.region_name || ""
      };
    } catch {
      return {};
    }
  }

  async function loadHits() {
    const r = await fetch(ENDPOINT, {
      headers: { "X-Mantle-Key": KEY },
      cache: "no-store"
    });
    if (!r.ok) return [];
    const j = await r.json();
    return Array.isArray(j?.hits) ? j.hits : [];
  }

  async function saveHits(hits) {
    await fetch(ENDPOINT, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-Mantle-Key": KEY
      },
      body: JSON.stringify({ hits, v: 3 }),
      keepalive: true
    });
  }

  // ——— Dwell / engagement (pasif, canlı ping yok) ———
  let ap = null;
  function openEngagement() {
    const startWall = Date.now();
    let startVis = startWall;
    let seenMs = 0;
    let maxScr = 0;
    let clk = 0;
    let tap = 0;
    let key = 0;
    let mxScr = document.documentElement ? document.documentElement.scrollHeight : 0;

    function scr() {
      const h = document.documentElement && document.documentElement.scrollHeight;
      const v = document.body && document.body.scrollHeight;
      const m = Math.max(h || 0, v || 0);
      if (m > 0) {
        const y = (window.scrollY || document.documentElement.scrollTop || 0) + window.innerHeight;
        const p = Math.min(100, Math.round((y / m) * 100));
        if (p > maxScr) maxScr = p;
      }
    }

    function oc() {
      scr();
    }

    function onClick() {
      clk++;
    }
    function onTouch() {
      tap++;
    }
    function onKey() {
      key++;
    }
    function onVis() {
      const now = Date.now();
      if (document.hidden) {
        seenMs += now - startVis;
      } else {
        startVis = now;
      }
    }

    scr();
    window.addEventListener("scroll", scr, { passive: true });
    window.addEventListener("resize", oc);
    document.addEventListener("click", onClick);
    document.addEventListener("touchstart", onTouch, { passive: true });
    document.addEventListener("keydown", onKey);
    document.addEventListener("visibilitychange", onVis);

    let timer = null;
    let beats = [];
    let pageStartAt = startWall;

    function snapshot() {
      const now = Date.now();
      const liveSeen = seenMs + (document.hidden ? 0 : now - startVis);
      return {
        wall: Math.round((now - pageStartAt) / 1000),
        seen: Math.round(liveSeen / 1000),
        scr: maxScr,
        clk,
        tap,
        key
      };
    }

    function beat() {
      const s = snapshot();
      beats.push(s);
      if (beats.length > 40) beats = beats.slice(-40);
    }
    timer = setInterval(beat, 4000);

    return {
      snapshot,
      beats: () => beats.slice(),
      cleanup() {
        clearInterval(timer);
        window.removeEventListener("scroll", scr);
        window.removeEventListener("resize", oc);
        document.removeEventListener("click", onClick);
        document.removeEventListener("touchstart", onTouch);
        document.removeEventListener("keydown", onKey);
        document.removeEventListener("visibilitychange", onVis);
      }
    };
  }

  function pagePath() {
    try {
      const u = new URL(location.href);
      // cache-bust (?v=19) sayfa istatistiğini parçalamasın
      u.searchParams.delete("v");
      const q = u.searchParams.toString();
      return u.pathname + (q ? "?" + q : "");
    } catch {
      return (location.pathname || "/") + (location.search || "");
    }
  }

  async function track() {
    const path = pagePath();
    if (shouldSkip(path)) return;

    const ua = navigator.userAgent || "";
    const b = botInfo(ua);
    const d = deviceProfile(ua);
    const g = await geoSoft();

    const eng = openEngagement();
    const beatTimer = setInterval(() => {
      try {
        const s = eng.snapshot();
        const raw = sessionStorage.getItem(dedupeKey(path) + ":live");
        const prev = raw ? Number(raw) : 0;
        if (s.seen !== prev) sessionStorage.setItem(dedupeKey(path) + ":live", String(s.seen));
      } catch {}
    }, 5000);

    await new Promise((res) => setTimeout(res, 800));

    const initial = eng.snapshot();

    const hit = {
      t: Math.floor(Date.now() / 1000),
      p: path.slice(0, 180),
      r: String(document.referrer || "").slice(0, 220),
      ua: ua.slice(0, 220),
      l: String(navigator.language || "").slice(0, 24),
      tz: (() => {
        try {
          return Intl.DateTimeFormat().resolvedOptions().timeZone || "";
        } catch {
          return "";
        }
      })(),
      s: `${screen.width || 0}x${screen.height || 0}`,
      sid: sid(),
      vid: vid(),
      bot: b.bot,
      bn: b.botName,
      d: d.d,
      os: d.os,
      br: d.br,
      model: d.model,
      touch: d.touch,
      dpr: d.dpr,
      vw: d.vw,
      vh: d.vh,
      ori: d.ori,
      net: d.net,
      mem: d.mem,
      cores: d.cores,
      plat: d.plat,
      c: g.c || "",
      ci: g.ci || "",
      region: g.region || "",
      o: String(g.o || "").slice(0, 80),
      dwell0: initial.wall,
      seen0: initial.seen,
      scr0: initial.scr,
      clk0: initial.clk,
      tap0: initial.tap,
      beats0: eng.beats()
    };

    markSent(path);

    try {
      const prev = await loadHits();
      const next = prev.concat([hit]).slice(-MAX_HITS);
      await saveHits(next);
    } catch {
      /* sessiz — siteyi bozma */
    }

    // ——— Detay eki: canlı ping değil, pasif dwell ———
    // Ara kayıt (45sn) + kapanışta final; çift yazma yok.
    let flushed = false;
    let saving = false;
    function writeSnapshot(isFinal) {
      if (saving) return;
      saving = true;
      try {
        const s = eng.snapshot();
        const beats = eng.beats();
        s.bot = b.bot;
        s.bn = b.botName;
        s.p = path.slice(0, 180);
        s.sid = sid();
        s.vid = vid();
        s.t = Math.floor(Date.now() / 1000);
        s.d = d.d;
        s.os = d.os;
        s.br = d.br;
        s.model = d.model;
        s.c = g.c || "";
        s.ci = g.ci || "";
        s.beats = beats;
        if (isFinal) {
          clearInterval(beatTimer);
          clearInterval(updater);
          eng.cleanup();
        }
        loadHits()
          .then((prev) => {
            const idx = prev.findIndex(
              (h) => h && h.sid === hit.sid && h.p === hit.p && Math.abs((h.t || 0) - hit.t) <= 5
            );
            const arr = prev.slice();
            if (idx >= 0) arr[idx] = { ...arr[idx], dwell: s.wall, seen: s.seen, scr: s.scr, clk: s.clk, tap: s.tap, key: s.key, beats: s.beats, tExit: s.t };
            else arr.push({ ...hit, dwell: s.wall, seen: s.seen, scr: s.scr, clk: s.clk, tap: s.tap, key: s.key, beats: s.beats, tExit: s.t });
            return saveHits(arr.slice(-MAX_HITS));
          })
          .catch(() => {})
          .finally(() => { saving = false; });
      } catch { saving = false; }
    }
    function flush() {
      if (flushed) return;
      flushed = true;
      writeSnapshot(true);
    }
    // iOS Safari pagehide sık düşürüyor; 15sn ara kayıt daha güvenli
    const updater = setInterval(() => { if (!flushed) writeSnapshot(false); }, 15000);

    window.addEventListener("pagehide", flush, { once: true });
    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        try {
          const s = eng.snapshot();
          sessionStorage.setItem(dedupeKey(path) + ":seen", String(s.seen));
        } catch {}
      }
    });
    // Sekme açık unutulur kaçarsa en fazla 10 dk sonra final kapansın.
    setTimeout(flush, 600000);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => {
      setTimeout(track, 400);
    });
  } else {
    setTimeout(track, 400);
  }
})();
