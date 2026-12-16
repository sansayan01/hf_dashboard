// Compress rasterised certificate pages to WebP.
import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';

const root = path.resolve('public/docs/preview');
let before = 0;
let after = 0;

const walk = async (dir) => {
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) await walk(full);
    else if (entry.name.endsWith('.png')) {
      const buf = fs.readFileSync(full);
      before += buf.length;
      const webp = await sharp(buf).resize({ width: 1400, withoutEnlargement: true }).webp({ quality: 82 }).toBuffer();
      after += webp.length;
      fs.writeFileSync(full.replace(/\.png$/, '.webp'), webp);
      fs.unlinkSync(full);
    }
  }
};

await walk(root);
console.log(`PNG ${(before / 1048576).toFixed(2)} MB -> WebP ${(after / 1048576).toFixed(2)} MB`);
