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
      body: JSON.stringify({ hits, v: 2 }),
      keepalive: true
    });
  }

  async function track() {
    const path = (location.pathname || "/") + (location.search || "");
    if (shouldSkip(path)) return;

    const ua = navigator.userAgent || "";
    const b = botInfo(ua);
    const d = deviceProfile(ua);
    const g = await geoSoft();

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
      o: String(g.o || "").slice(0, 80)
    };

    markSent(path);

    try {
      const prev = await loadHits();
      const next = prev.concat([hit]).slice(-MAX_HITS);
      await saveHits(next);
    } catch {
      /* sessiz — siteyi bozma */
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => {
      setTimeout(track, 400);
    });
  } else {
    setTimeout(track, 400);
  }
})();
