// Gera o tema de WordPress a partir do site em Astro.
// Uso: npm run tema   (faz o build do Astro e gera wordpress/build/carolina-mamede.zip)
//
// O que vem de onde:
//   wordpress/theme/        PHP escrito à mão (cabeçalho, rodapé, blog, leads, configurações)
//   dist/<página>/index.html  conteúdo pronto das páginas institucionais -> static/<página>.html
//   dist/_astro/*.css        estilos -> assets/css/site.css
//   dist/**/*.html scripts   scripts do site -> assets/js/site.js
//   dist/blog/<artigo>/      artigos iniciais -> content/artigos.json
import { readFileSync, writeFileSync, mkdirSync, rmSync, cpSync, readdirSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { execFileSync } from 'node:child_process';

// Dados de src/lib/constants.ts (lidos do arquivo, sem precisar compilar TypeScript)
const constants = readFileSync('src/lib/constants.ts', 'utf8');
const SITE_INFO = Object.fromEntries(
  [...constants.matchAll(/^\s{2}(\w+):\s*'([^']*)'/gm)].map((m) => [m[1], m[2]])
);

const DIST = 'dist';
const SRC = 'wordpress/theme';
const OUT_ROOT = 'wordpress/build';
const SLUG = 'carolina-mamede';
const OUT = join(OUT_ROOT, SLUG);

rmSync(OUT_ROOT, { recursive: true, force: true });
mkdirSync(OUT, { recursive: true });
cpSync(SRC, OUT, { recursive: true });

const read = (p) => readFileSync(p, 'utf8');

// ---------- Páginas estáticas ----------
const pages = {
  home: 'index.html',
  '404': '404.html',
  sobre: 'sobre/index.html',
  areas: 'areas/index.html',
  obesidade: 'obesidade/index.html',
  diabetes: 'diabetes/index.html',
  tireoide: 'tireoide/index.html',
  menopausa: 'menopausa/index.html',
  colesterol: 'colesterol/index.html',
  'consulta-online': 'consulta-online/index.html',
  'material-gratuito': 'material-gratuito/index.html',
  obrigado: 'obrigado/index.html',
  contato: 'contato/index.html',
  'politica-de-privacidade': 'politica-de-privacidade/index.html',
};

/** Pega o trecho de um elemento <div ...> balanceando divs aninhadas. Retorna [início do conteúdo, fim do conteúdo]. */
function divRange(html, openIdx) {
  const startContent = html.indexOf('>', openIdx) + 1;
  const re = /<div\b|<\/div>/g;
  re.lastIndex = startContent;
  let depth = 1;
  let m;
  while ((m = re.exec(html))) {
    depth += m[0] === '</div>' ? -1 : 1;
    if (depth === 0) return [startContent, m.index];
  }
  throw new Error('div sem fechamento');
}

function toTokens(html) {
  let h = html;
  const swap = (from, to) => {
    if (from) h = h.split(from).join(to);
  };
  // Endpoint do formulário e PDF do guia
  h = h.replace('data-endpoint="/api/lead"', 'data-endpoint="{{acm:lead_url}}"');
  h = h.replace('href="#" id="downloadPdfBtn"', 'href="{{acm:pdf_url}}" id="downloadPdfBtn"');
  // Dados editáveis no painel
  swap(SITE_INFO.address, '{{acm:address}}');
  swap(SITE_INFO.hours, '{{acm:hours}}');
  swap(SITE_INFO.googleMapsUrl, '{{acm:maps_url}}');
  swap(`wa.me/${SITE_INFO.phoneRaw}`, 'wa.me/{{acm:phone_raw}}');
  swap(SITE_INFO.phoneDisplay, '{{acm:phone_display}}');
  // Imagens do tema
  h = h.replace(/(src|href)="\/images\//g, '$1="{{acm:theme}}/images/');
  // Links internos: /sobre -> {{acm:home}}/sobre/
  h = h.replace(/href="\/(?!\/)([^"#?]*)([#?][^"]*)?"/g, (all, path, rest = '') => {
    if (/\.[a-z0-9]{2,4}$/i.test(path)) return `href="{{acm:home}}/${path}${rest}"`;
    const p = path ? path.replace(/\/?$/, '/') : '';
    return `href="{{acm:home}}/${p}${rest}"`;
  });
  return h;
}

const meta = {};
mkdirSync(join(OUT, 'static'), { recursive: true });
for (const [key, file] of Object.entries(pages)) {
  const html = read(join(DIST, file));
  const head = html.slice(html.indexOf('<head>'), html.indexOf('</head>'));
  let main = html.slice(html.indexOf('<main id="main-content">') + '<main id="main-content">'.length, html.indexOf('</main>'));

  if (key === 'home') {
    const at = main.indexOf('data-wp="ultimos-artigos"');
    if (at < 0) throw new Error('marcador de últimos artigos não encontrado na home');
    const open = main.lastIndexOf('<div', at);
    const [a, b] = divRange(main, open);
    main = main.slice(0, a) + '<!--acm:ultimos-artigos-->' + main.slice(b);
  }
  // Scripts de página saem daqui e vão para o site.js
  main = main.replace(/<script(?![^>]*ld\+json)[^>]*>[\s\S]*?<\/script>/g, '');
  writeFileSync(join(OUT, 'static', `${key}.html`), toTokens(main).trim() + '\n');

  const attr = (re) => (head.match(re) || [])[1] || '';
  const decode = (s) => s.replace(/&amp;/g, '&').replace(/&quot;/g, '"').replace(/&#39;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>');
  const ogImage = attr(/property="og:image" content="([^"]+)"/).replace(SITE_INFO.domain, '');
  meta[key] = {
    title: decode(attr(/<title>([^<]*)<\/title>/)),
    description: decode(attr(/name="description" content="([^"]*)"/)),
    robots: attr(/name="robots" content="([^"]*)"/),
    ogType: attr(/property="og:type" content="([^"]*)"/),
    ogImage: ogImage.startsWith('/') ? ogImage : '/images/og-default.jpg',
    jsonld: [...head.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((m) =>
      m[1]
        .split(`${SITE_INFO.domain}/images/`).join('{{acm:theme}}/images/')
        .split(SITE_INFO.domain).join('{{acm:home}}')
        .split(JSON.stringify(SITE_INFO.address).slice(1, -1)).join('{{acm:address}}')
    ),
  };
}
// O JSON-LD guarda {{acm:home}}; o PHP troca pelo endereço real.
writeFileSync(join(OUT, 'static', 'meta.json'), JSON.stringify(meta, null, 1));

// ---------- CSS, fontes, imagens ----------
mkdirSync(join(OUT, 'assets/css'), { recursive: true });
const cssFiles = readdirSync(join(DIST, '_astro')).filter((f) => f.endsWith('.css'));
let css = cssFiles.map((f) => read(join(DIST, '_astro', f))).join('\n');
css = css.replace(/url\(\/assets\/fonts\//g, 'url(../fonts/');
css += `
/* Ajustes para o WordPress */
.admin-bar header.site{top:32px}
@media (max-width:782px){.admin-bar header.site{top:46px}}
.screen-reader-text{border:0;clip:rect(1px,1px,1px,1px);clip-path:inset(50%);height:1px;margin:-1px;overflow:hidden;padding:0;position:absolute;width:1px;word-wrap:normal!important}
.prose img,.prose video,.prose iframe{max-width:100%;height:auto;border-radius:14px}
.prose figure{margin:28px 0}
.prose figcaption,.wp-element-caption{font-size:13px;color:var(--muted);margin-top:8px;text-align:center}
.prose .alignleft{float:left;margin:6px 24px 16px 0}
.prose .alignright{float:right;margin:6px 0 16px 24px}
.prose .aligncenter{margin-left:auto;margin-right:auto;display:block}
.prose blockquote{border-left:3px solid var(--terra);padding:4px 0 4px 20px;margin:24px 0;color:var(--brown)}
.filters .page-numbers.dots{border:0;background:none}
`;
writeFileSync(join(OUT, 'assets/css/site.css'), css);
cpSync('public/assets/fonts', join(OUT, 'assets/fonts'), { recursive: true });
cpSync('public/favicon.svg', join(OUT, 'assets/favicon.svg'));
cpSync('public/images', join(OUT, 'images'), { recursive: true });

// ---------- JavaScript ----------
const scripts = new Map();
(function walk(dir) {
  for (const f of readdirSync(dir, { withFileTypes: true })) {
    const p = join(dir, f.name);
    if (f.isDirectory()) walk(p);
    else if (f.name.endsWith('.html')) {
      for (const m of read(p).matchAll(/<script(?![^>]*ld\+json)[^>]*>([\s\S]*?)<\/script>/g)) {
        const code = m[1].trim();
        if (!code || code.includes('gaId') || code.includes('blogSearchInput')) continue;
        scripts.set(code, true);
      }
    }
  }
})(DIST);

const ga = `
// Google Analytics 4: só carrega após o aceite de cookies.
(function () {
  var gaId = (window.ACM && window.ACM.gaId) || '';
  function initGA() {
    if (window._gaLoaded || !/^G-[A-Z0-9]+$/.test(gaId)) return;
    window._gaLoaded = true;
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + gaId;
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', gaId, { page_path: window.location.pathname });
  }
  try { if (localStorage.getItem('cookie_consent') === 'accepted') initGA(); } catch (e) {}
  window.addEventListener('cookie_consent_granted', initGA);
  document.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('.js-wa-trigger');
    if (el && typeof window.gtag === 'function') {
      window.gtag('event', 'whatsapp_click', { origin: el.getAttribute('data-origin') || 'unknown', page_location: location.href, page_path: location.pathname });
    }
  });
})();
`;
const js =
  '/* Scripts do site Dra. Ana Carolina Mamede. Gerado por scripts/wordpress-tema.mjs */\n' +
  ga +
  [...scripts.keys()].map((c) => `(() => {\n${c}\n})();`).join('\n');
mkdirSync(join(OUT, 'assets/js'), { recursive: true });
writeFileSync(join(OUT, 'assets/js/site.js'), js);

// ---------- Artigos iniciais ----------
const artigos = [];
for (const f of readdirSync('src/content/blog').filter((x) => x.endsWith('.md')).sort()) {
  const slug = f.replace(/\.md$/, '');
  const src = read(join('src/content/blog', f));
  const fm = src.split('---')[1];
  const field = (k) => ((fm.match(new RegExp(`^${k}:\\s*(.*)$`, 'm')) || [])[1] || '').trim().replace(/^["']|["']$/g, '');
  const page = read(join(DIST, 'blog', slug, 'index.html'));
  const start = page.indexOf('<div class="prose">') + '<div class="prose">'.length;
  const end = page.indexOf('<div class="inline-cta">', start);
  let html = page.slice(start, end).trim();
  html = html.replace(/<h2 id="[^"]*">/g, '<h2>');
  html = toTokens(html).split('{{acm:home}}').join('');
  artigos.push({
    slug,
    title: field('title'),
    description: field('description'),
    category: field('category'),
    date: new Date(field('publishDate')).toISOString().slice(0, 10) + ' 09:00:00',
    readingTime: Number(field('readingTime')) || 5,
    html,
  });
}
mkdirSync(join(OUT, 'content'), { recursive: true });
writeFileSync(join(OUT, 'content', 'artigos.json'), JSON.stringify(artigos, null, 1));

// ---------- Pacote ----------
const zip = `${SLUG}.zip`;
execFileSync('zip', ['-qr', zip, SLUG], { cwd: OUT_ROOT });
console.log(`Tema gerado: ${join(OUT_ROOT, zip)} (${Object.keys(pages).length} páginas, ${artigos.length} artigos, ${scripts.size} scripts)`);
