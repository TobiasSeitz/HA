import { defineConfig } from 'astro/config';

// Lokales Dev-Middleware-Plugin, damit /api/bpm.php auch bei `npm run dev` ohne PHP live funktioniert
function localBpmProxyPlugin() {
  return {
    name: 'local-bpm-proxy',
    configureServer(server) {
      server.middlewares.use('/api/bpm.php', async (req, res) => {
        const url = new URL(req.url || '', 'http://localhost');
        const cover = url.searchParams.get('cover');
        if (cover) {
          try {
            const imgRes = await fetch(cover);
            if (imgRes.ok) {
              res.setHeader('Content-Type', 'image/jpeg');
              const buf = Buffer.from(await imgRes.arrayBuffer());
              res.end(buf);
              return;
            }
          } catch {}
          res.statusCode = 404;
          res.end();
          return;
        }

        const q = (url.searchParams.get('q') || '').trim();
        res.setHeader('Content-Type', 'application/json; charset=utf-8');
        if (q.length < 2) {
          res.end(JSON.stringify({ results: [] }));
          return;
        }
        try {
          const searchRes = await fetch(`https://api.deezer.com/search?limit=6&q=${encodeURIComponent(q)}`);
          const searchData = await searchRes.json();
          const tracks = (searchData.data || []).slice(0, 6);
          const detailed = await Promise.all(
            tracks.map(async (t) => {
              let bpm = Math.round(Number(t.bpm || 0));
              if (!bpm && t.id) {
                try {
                  const dRes = await fetch(`https://api.deezer.com/track/${t.id}`);
                  const dData = await dRes.json();
                  bpm = Math.round(Number(dData.bpm || 0));
                } catch {}
              }
              if (bpm < 30 || bpm > 260) return null;
              const rawCover = t.album?.cover_small || null;
              return {
                title: t.title || '',
                artist: t.artist?.name || '',
                bpm,
                timeSig: null,
                cover: rawCover ? `/api/bpm.php?cover=${encodeURIComponent(rawCover)}` : null,
                source: 'deezer',
              };
            })
          );
          res.end(JSON.stringify({ results: detailed.filter(Boolean) }));
        } catch {
          res.end(JSON.stringify({ results: [] }));
        }
      });
    },
  };
}

export default defineConfig({
  site: 'https://www.hitzen-audio.de',
  output: 'static',
  i18n: {
    defaultLocale: 'de',
    locales: ['de', 'en'],
    routing: {
      prefixDefaultLocale: false
    }
  },
  vite: {
    plugins: [localBpmProxyPlugin()]
  },
  build: {
    assets: '_assets'
  }
});
