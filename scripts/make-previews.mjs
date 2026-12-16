// Rasterise certificate PDFs into web-friendly page images (for online-only preview).
import { pdf } from 'pdf-to-img';
import fs from 'node:fs';
import path from 'node:path';

const docsDir = path.resolve('public/docs');
const outDir = path.resolve('public/docs/preview');

const targets = [
  { file: '80g.pdf', slug: '80g', max: 3 },
  { file: 'darpan.pdf', slug: 'darpan', max: 14 },
  { file: 'lei.pdf', slug: 'lei', max: 3 },
  { file: 'form-12a.pdf', slug: 'form-12a', max: 3 },
  { file: 'pan.pdf', slug: 'pan', max: 3 },
];

fs.mkdirSync(outDir, { recursive: true });

for (const t of targets) {
  const pdfPath = path.join(docsDir, t.file);
  if (!fs.existsSync(pdfPath)) {
    console.log(`SKIP ${t.file} (missing)`);
    continue;
  }
  const doc = await pdf(pdfPath, { scale: 1.6 });
  const dir = path.join(outDir, t.slug);
  fs.mkdirSync(dir, { recursive: true });

  let n = 0;
  for await (const page of doc) {
    n += 1;
    fs.writeFileSync(path.join(dir, `page-${String(n).padStart(2, '0')}.png`), page);
    if (n >= t.max) break;
  }
  console.log(`${t.file} -> ${n} page(s) @ ${t.slug}`);
}

console.log('DONE');
