import { defineConfig } from 'astro/config';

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
  build: {
    assets: '_assets'
  }
});
