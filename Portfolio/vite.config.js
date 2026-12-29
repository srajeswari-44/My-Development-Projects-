import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// base: './' keeps every asset path relative, so the built `dist` folder
// works on Netlify Drop, GitHub Pages, or any static host / sub-folder.
export default defineConfig({
  plugins: [react()],
  base: './',
});
