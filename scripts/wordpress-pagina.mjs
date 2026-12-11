// Gera um bloco HTML único da página inicial para colar no WordPress
// (bloco "HTML personalizado" numa página com o modelo "Elementor Canvas").
// Uso: npm run build && node scripts/wordpress-pagina.mjs
import { readFileSync, writeFileSync, readdirSync, mkdirSync } from 'node:fs';
import { join, extname } from 'node:path';

const dist = 'dist';
const html = readFileSync(join(dist, 'index.html'), 'utf8');

const cssFiles = [...html.matchAll(/<link rel="stylesheet" href="([^"]+)"/g)].map((m) => m[1]);
let css = cssFiles.map((f) => readFileSync(join(dist, f), 'utf8')).join('\n');
css = css.replace(/@font-face\{[^}]*\}/g, '');

const head = html.slice(html.indexOf('<head>'), html.indexOf('</head>'));
const headScripts = (head.match(/<script[\s\S]*?<\/script>/g) || []).join('\n');
let body = html.slice(html.indexOf('<body>') + 6, html.lastIndexOf('</body>'));

// Imagens locais viram data URI, para não depender da Biblioteca de Mídia
const mime = { '.webp': 'image/webp', '.jpg': 'image/jpeg', '.jpeg': 'image/jpeg', '.png': 'image/png', '.svg': 'image/svg+xml' };
body = body.replace(/src="(\/images\/[^"]+)"/g, (all, p) => {
  try {
    const buf = readFileSync(join(dist, p));
    return `src="data:${mime[extname(p)]};base64,${buf.toString('base64')}"`;
  } catch {
    return all; // imagem ainda não existe (ex.: capas do blog)
  }
});

// Links internos apontam para o site; no WordPress as páginas ainda não existem
const site = process.env.SITE_URL || '';
if (site) body = body.replace(/href="\/(?!\/)/g, `href="${site}/`);

// Neutraliza estilos do tema e do Elementor que vazam para dentro da página
const reset = `
html{margin-top:0!important}
body{margin:0;padding:0;background:#fff}
#wpadminbar~*{margin-top:0}
.acm-page{font-weight:400;letter-spacing:normal}
.acm-page :is(h1,h2,h3,h4,h5,h6){letter-spacing:normal}
`;

const out = `<!-- Página inicial nova da Dra. Ana Carolina Mamede. Gerado por scripts/wordpress-pagina.mjs -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Roboto:wght@300;400;500;700&display=swap">
<style>${reset}${css}</style>
${headScripts}
<div class="acm-page">
${body}
</div>
`;
mkdirSync('preview', { recursive: true });
writeFileSync('preview/wordpress-pagina-inicio.html', out);
console.log('preview/wordpress-pagina-inicio.html', Math.round(out.length / 1024), 'KB');
