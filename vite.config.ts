import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import DefineOptions from 'unplugin-vue-define-options/vite'
import { watch } from "vite-plugin-watch"
import * as child from "child_process";

const commitHash = child.execSync('git rev-parse --short HEAD').toString();

export default defineConfig({
  resolve: {
    alias: {
      "@": "/resources/js",
      "~": "/node_modules",
    },
  },
  define: {
    'import.meta.env.VITE_APP_VERSION': JSON.stringify(commitHash)
  },
  plugins: [
    DefineOptions(),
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
      pattern: "app/{Data,Enums}/**/*.php",
      command: "php artisan typescript:transform",
      onInit: true,
    }),
    watch({
      pattern: "routes/*.php",
      command: "php artisan trail:generate",
      onInit: true,
    }),
  ],
});
