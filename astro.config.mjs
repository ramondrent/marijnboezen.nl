import { defineConfig } from 'astro/config';
import tailwind from '@astrojs/tailwind';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://marijnboezen.nl',
  redirects: {
    '/about': '/',
    '/services': '/',
    '/contact': '/',
    '/success': '/',
  },
  integrations: [
    tailwind(),
    sitemap({
      filter: (page) => page === 'https://marijnboezen.nl/' || page === 'https://marijnboezen.nl',
    }),
  ],
});
