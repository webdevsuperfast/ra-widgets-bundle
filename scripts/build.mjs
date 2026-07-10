import * as esbuild from 'esbuild';
import { createRequire } from 'node:module';
import { readFile, writeFile, mkdir, stat } from 'node:fs/promises';
import { existsSync } from 'node:fs';

const require = createRequire(import.meta.url);
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const cmq = require('css-mqpacker');
const tailwindcss = require('@tailwindcss/postcss');
const { watch: chokidarWatch } = require('chokidar');

const isWatch = process.argv.includes('--watch');

async function buildSwiperCSS() {
  const publicCssDir = 'public/css';
  const targetFile = `${publicCssDir}/swiper.css`;

  if (!existsSync(targetFile)) {
    await mkdir(publicCssDir, { recursive: true });
  }

  if (existsSync(targetFile)) {
    const targetStats = await stat(targetFile);
    if (Date.now() - targetStats.mtimeMs < 300000) {
      return;
    }
  }

  console.log('[CSS] Building Swiper...');
  const sourceFile = 'node_modules/swiper/swiper-bundle.css';

  if (existsSync(sourceFile)) {
    const content = await readFile(sourceFile, 'utf8');
    const result = await postcss([autoprefixer(), cssnano({ preset: 'default' })]).process(content, {
      from: undefined,
    });
    await writeFile(targetFile, result.css);
    console.log(`[CSS] Swiper compiled to ${targetFile}`);
  }
}

async function buildWidgetCSS() {
  console.log('[CSS] Compiling widget.css...');
  const start = Date.now();

  const widgetCSSSource = await readFile('public/css/widget.css', 'utf8');
  const postcssResult = await postcss([
    tailwindcss(),
    autoprefixer(),
    cssnano({ preset: 'default' }),
    cmq(),
  ]).process(widgetCSSSource, {
    from: 'public/css/widget.css',
  });

  await mkdir('public/css', { recursive: true });
  await writeFile('public/css/widget.css', postcssResult.css);

  console.log(`[CSS] widget.css built in ${Date.now() - start}ms`);
}

async function buildJS() {
  console.log('[JS] Minifying...');
  const start = Date.now();

  await Promise.all([
    esbuild.build({
      entryPoints: ['public/js/sources/widget.js'],
      bundle: true,
      minify: true,
      outfile: 'public/js/widget.min.js',
      target: 'es2015',
      platform: 'browser',
    }),
    esbuild.build({
      entryPoints: ['node_modules/swiper/swiper-bundle.js'],
      bundle: true,
      minify: true,
      outfile: 'public/js/swiper.min.js',
      target: 'es2015',
      platform: 'browser',
    }),
  ]);

  console.log(`[JS] widget.min.js + swiper.min.js built in ${Date.now() - start}ms`);
}

async function build() {
  const start = Date.now();
  await Promise.all([buildSwiperCSS(), buildWidgetCSS(), buildJS()]);
  console.log(`[build] Done in ${Date.now() - start}ms`);
}

if (isWatch) {
  console.log('Watching for changes...\n');

  const jsCtx = await esbuild.context({
    entryPoints: ['public/js/sources/widget.js'],
    bundle: true,
    minify: true,
    outfile: 'public/js/widget.min.js',
    target: 'es2015',
    platform: 'browser',
    logLevel: 'warning',
    plugins: [{
      name: 'rebuild-log',
      setup(build) {
        build.onEnd(() => console.log('[JS] widget.min.js rebuilt'));
      },
    }],
  });
  await jsCtx.watch();

  const swiperCtx = await esbuild.context({
    entryPoints: ['node_modules/swiper/swiper-bundle.js'],
    bundle: true,
    minify: true,
    outfile: 'public/js/swiper.min.js',
    target: 'es2015',
    platform: 'browser',
    logLevel: 'warning',
  });
  await swiperCtx.watch();

  await build();

  const cleanup = async () => {
    await jsCtx.dispose();
    await swiperCtx.dispose();
    process.exit(0);
  };
  process.on('SIGINT', cleanup);
  process.on('SIGTERM', cleanup);
} else {
  build().catch((err) => {
    console.error(err);
    process.exit(1);
  });
}
