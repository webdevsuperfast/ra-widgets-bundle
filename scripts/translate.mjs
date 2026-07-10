import { createRequire } from 'node:module';
const require = createRequire(import.meta.url);
const wpPot = require('wp-pot');

wpPot({
  src: '**/*.php',
  destFile: 'languages/ra-widgets-bundle.pot',
  domain: 'ra-widgets-bundle',
  package: 'RA Widgets Bundle',
});
