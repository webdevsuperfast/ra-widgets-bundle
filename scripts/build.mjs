import * as esbuild from 'esbuild';
import { createRequire } from 'node:module';
import { readFile, writeFile, mkdir, copyFile, stat } from 'node:fs/promises';
import { existsSync } from 'node:fs';

const require = createRequire(import.meta.url);
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const cmq = require('css-mqpacker');
const tailwindcss = require('@tailwindcss/postcss');
const { watch: chokidarWatch } = require('chokidar');

const isWatch = process.argv.includes('--watch');

async function buildOwlCarouselCSS() {
  const publicCssDir = 'public/css';
  const targetFile = `${publicCssDir}/owl-carousel.css`;

  if (!existsSync(targetFile)) {
    await mkdir(publicCssDir, { recursive: true });
  }

  if (existsSync(targetFile)) {
    const targetStats = await stat(targetFile);
    if (Date.now() - targetStats.mtimeMs < 300000) {
      return;
    }
  }

  console.log('[CSS] Building Owl Carousel...');
  const sourceFiles = [
    'node_modules/owl.carousel/dist/assets/owl.carousel.css',
    'node_modules/owl.carousel/dist/assets/owl.theme.default.css',
  ];

  let content = '';
  for (const file of sourceFiles) {
    if (existsSync(file)) {
      content += await readFile(file, 'utf8') + '\n';
    }
  }

  if (content) {
    const result = await postcss([autoprefixer(), cssnano({ preset: 'default' })]).process(content, {
      from: undefined,
    });
    await writeFile(targetFile, result.css);
    console.log(`[CSS] Owl Carousel compiled to ${targetFile}`);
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
      entryPoints: ['node_modules/owl.carousel/dist/owl.carousel.js'],
      bundle: true,
      minify: true,
      outfile: 'public/js/owl.carousel.min.js',
      target: 'es2015',
      platform: 'browser',
      external: ['jquery'],
    }),
  ]);

  console.log(`[JS] widget.min.js + owl.carousel.min.js built in ${Date.now() - start}ms`);
}

async function build() {
  const start = Date.now();
  await Promise.all([buildOwlCarouselCSS(), buildWidgetCSS(), buildJS()]);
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

  const owlCtx = await esbuild.context({
    entryPoints: ['node_modules/owl.carousel/dist/owl.carousel.js'],
    bundle: true,
    minify: true,
    outfile: 'public/js/owl.carousel.min.js',
    target: 'es2015',
    platform: 'browser',
    external: ['jquery'],
    logLevel: 'warning',
  });
  await owlCtx.watch();

  await build();

  const cleanup = async () => {
    await jsCtx.dispose();
    await owlCtx.dispose();
    await scssWatcher.close();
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
