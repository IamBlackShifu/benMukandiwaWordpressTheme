/* Build client-specific responsive derivatives. Originals are never modified. */
const fs = require('node:fs');
const path = require('node:path');
const sharp = require('sharp');

const root = path.resolve(__dirname, '..');
const originalDir = path.join(root, 'images');
const enhancedDir = path.join(root, 'client-assets', 'images', 'enhanced-source');
const outputDir = path.join(root, 'client-assets', 'images', 'optimized');
const widths = [417, 480, 600, 720, 768, 960, 1080, 1200, 1600, 1920];

const images = [
  ['1 (1).jpeg', 'recognition-thinkers360-top-25-customer-experience', 'recognition'],
  ['benson-mukandiwa-executive-portrait-hero-v1.png', 'benson-mukandiwa-executive-portrait-hero', 'hero', enhancedDir],
  ['1 (3).jpeg', 'benson-mukandiwa-facilitating-workshop', 'workshop'],
  ['1 (4).jpeg', 'recognition-thinkers360-top-50-culture', 'recognition'],
  ['1 (5).jpeg', 'benson-mukandiwa-conference-panel', 'speaking'],
  ['1 (6).jpeg', 'recognition-cx-world-games-judge-2022', 'recognition'],
  ['1 (7).jpeg', 'benson-mukandiwa-outdoor-speech', 'speaking'],
  ['1 (8).jpeg', 'benson-mukandiwa-workshop-speaker-portrait', 'workshop'],
  ['1 (9).jpeg', 'recognition-thinkers360-top-voice-emea-2023', 'recognition'],
  ['1 (10).jpeg', 'benson-mukandiwa-training-session', 'workshop'],
  ['1 (11).jpeg', 'benson-mukandiwa-presenting-workshop', 'consulting'],
  ['1 (12).jpeg', 'recognition-thinkers360-top-10-customer-loyalty', 'recognition'],
  ['1 (13).jpeg', 'benson-mukandiwa-evening-emcee-watermarked', 'speaking'],
  ['benson-mukandiwa-speaking-outdoor-v1.png', 'benson-mukandiwa-speaking-outdoor-feature', 'speaking', enhancedDir],
  ['1 (15).jpeg', 'recognition-thinkers360-top-25-open-source', 'recognition'],
  ['1 (16).jpeg', 'benson-mukandiwa-conference-collage', 'media'],
  ['1 (17).jpeg', 'recognition-cx-world-games-judge-2024', 'recognition'],
  ['1 (18).jpeg', 'benson-mukandiwa-seamless-africa-panel', 'media'],
  ['1 (19).jpeg', 'benson-mukandiwa-gulf-cx-awards-portrait', 'profile'],
];

async function build() {
  fs.mkdirSync(outputDir, { recursive: true });
  const manifest = [];

  for (const [filename, slug, role, customDir] of images) {
    const source = path.join(customDir || originalDir, filename);
    const metadata = await sharp(source).metadata();
    const targetWidths = widths.filter((width) => width <= metadata.width);
    if (!targetWidths.includes(metadata.width)) targetWidths.push(metadata.width);
    targetWidths.sort((a, b) => a - b);
    const destination = path.join(outputDir, slug);
    fs.mkdirSync(destination, { recursive: true });
    const variants = [];

    for (const width of [...new Set(targetWidths)]) {
      const base = path.join(destination, `${slug}-${width}w`);
      const common = sharp(source).rotate().resize({ width, withoutEnlargement: true });
      await common.clone().jpeg({ quality: 84, mozjpeg: true }).toFile(`${base}.jpg`);
      await common.clone().webp({ quality: 82, effort: 5 }).toFile(`${base}.webp`);
      await common.clone().avif({ quality: 50, effort: 5 }).toFile(`${base}.avif`);
      variants.push({ width, jpeg: path.relative(root, `${base}.jpg`).replaceAll('\\', '/'), webp: path.relative(root, `${base}.webp`).replaceAll('\\', '/'), avif: path.relative(root, `${base}.avif`).replaceAll('\\', '/') });
    }

    manifest.push({ source: path.relative(root, source).replaceAll('\\', '/'), slug, role, originalWidth: metadata.width, originalHeight: metadata.height, variants });
  }

  const socialDir = path.join(outputDir, 'benson-mukandiwa-social-share');
  const socialSource = path.join(enhancedDir, 'benson-mukandiwa-speaking-outdoor-v1.png');
  fs.mkdirSync(socialDir, { recursive: true });
  const socialBase = path.join(socialDir, 'benson-mukandiwa-social-share-1200x630');
  const socialImage = sharp(socialSource).rotate().resize({ width: 1200, height: 630, fit: 'cover', position: 'attention', withoutEnlargement: true });
  await socialImage.clone().jpeg({ quality: 84, mozjpeg: true }).toFile(`${socialBase}.jpg`);
  await socialImage.clone().webp({ quality: 82, effort: 5 }).toFile(`${socialBase}.webp`);
  await socialImage.clone().avif({ quality: 50, effort: 5 }).toFile(`${socialBase}.avif`);

  fs.writeFileSync(path.join(outputDir, 'manifest.json'), `${JSON.stringify({ version: '0.1.0', generatedAt: new Date().toISOString(), images: manifest, social: { width: 1200, height: 630, source: path.relative(root, socialSource).replaceAll('\\', '/'), jpeg: path.relative(root, `${socialBase}.jpg`).replaceAll('\\', '/'), webp: path.relative(root, `${socialBase}.webp`).replaceAll('\\', '/'), avif: path.relative(root, `${socialBase}.avif`).replaceAll('\\', '/') } }, null, 2)}\n`);
  console.log(`Built ${manifest.length} image sets in ${path.relative(root, outputDir)}.`);
}

build().catch((error) => {
  console.error(error);
  process.exitCode = 1;
});
