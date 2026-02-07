/** @type {import('tailwindcss').Config} */
export default {
  content: ['./src/**/*.{astro,html,js,jsx,md,mdx,svelte,ts,tsx,vue}'],
  theme: {
    extend: {
      colors: {
        creme: '#e4e3e1',
        lightCreme: '#ebebeb',
        textGray: '#404040',
      },
      fontFamily: {
        cormorant: ['Cormorant', 'serif'],
        roxborough: ['Roxborough CF Light', 'serif'],
        afrah: ['Afrah', 'serif'],
      },
    },
  },
  plugins: [],
};
