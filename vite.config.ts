import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import { watch } from 'vite-plugin-watch';

export default defineConfig({
  build: {
    sourcemap: true,
  },
  resolve: {
    alias: {
      '@': '/resources/js',
      '~': '/node_modules',
    },
  },
  test: {
    include: [
      'resources/test/**/*.{test,spec}.?(c|m)[jt]s?(x)',
    ],
  },
  plugins: [
    laravel({
      publicDirectory: './public',
      hotFile: './public/hot',
      input: './resources/js/app.ts',
      refresh: true,
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
    watch({
      pattern: 'app/{Data,Enums}/**/*.php',
      command: 'php artisan app:generate-typescript',
      onInit: true,
    }),
    watch({
      pattern: 'routes/*.php',
      command: 'php artisan trail:generate',
      onInit: true,
    }),
  ],
});
