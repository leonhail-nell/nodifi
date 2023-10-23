import vue from '@vitejs/plugin-vue';
import { defineConfig } from 'vite';
import cssInjectedByJsPlugin from 'vite-plugin-css-injected-by-js';
import dts from 'vite-plugin-dts';
import { watch } from 'vite-plugin-watch';
import svgLoader from 'vite-svg-loader';

export default defineConfig({
  build: {
    outDir: '../public/widget',
    sourcemap: true,
    copyPublicDir: false,
    assetsInlineLimit: 12288, // 12KB
    rollupOptions: {
      input: 'js/widget.ts',
      output: {
        entryFileNames: `[name].js`,
        chunkFileNames: `[name].js`,
        assetFileNames: `[name].[ext]`,
      },
      external: ['nodifi-react'],
    },
  },
  resolve: {
    alias: {
      '@': '/js',
      '~': '/node_modules',
    },
  },
  plugins: [
    dts({
      tsconfigPath: './tsconfig.json',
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
      command: 'cd .. && php artisan app:generate-typescript',
      onInit: false,
    }),
    {
      name: 'custom-index',
      configureServer(server) {
        server.middlewares.use((req, _, next) => {
          if (req.url === '/') {
            req.url = '/resources/js/widget.html';
          }
          next();
        });
      },
    },
    cssInjectedByJsPlugin(),
    svgLoader(),
  ],
});
