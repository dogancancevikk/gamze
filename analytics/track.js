(() => {
  const NS = "gmonlinevbm3nd6sa8";
  const KEY = "eade82d382f1c3e82303ec5c19fdcbb354cfc81e030972940ad42dfba1c19a33";
  const ENDPOINT = `https://mantledb.sh/v2/${NS}/hits/recent`;
  const MAX_HITS = 180;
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
        o: j.organization || j.org || ""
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
      body: JSON.stringify({ hits }),
      keepalive: true
    });
  }

  async function track() {
    const path = (location.pathname || "/") + (location.search || "");
    if (shouldSkip(path)) return;

    const ua = navigator.userAgent || "";
    const b = botInfo(ua);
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
      bot: b.bot,
      bn: b.botName,
      c: g.c || "",
      ci: g.ci || "",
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
