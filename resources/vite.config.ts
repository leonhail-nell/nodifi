import react from '@vitejs/plugin-react';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import { watch } from 'vite-plugin-watch';

export default defineConfig({
  build: {
    target: 'esnext',
    sourcemap: true,
    outDir: '../public/build',
    rollupOptions: {
      output: {
        manualChunks: {
          react: ['react'],
          'react-dom': ['react-dom'],
          'nodifi-react': ['nodifi-react'],
        },
      },
    },
  },
  resolve: {
    alias: {
      '@': '/js',
      '~': '/node_modules',
    },
  },
  test: {
    include: ['test/**/*.{test,spec}.?(c|m)[jt]s?(x)'],
  },
  plugins: [
    laravel({
      publicDirectory: '../public',
      hotFile: '../public/hot',
      input: './js/app.ts',
      refresh: true,
    }),
    react(),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
    watch({
      pattern: '../app/{Data,Enums}/**/*.php',
      command: 'cd .. && php artisan app:generate-typescript',
      onInit: true,
    }),
    watch({
      pattern: '../routes/*.php',
      command: 'cd .. && php artisan trail:generate',
      onInit: true,
    }),
  ],
});
