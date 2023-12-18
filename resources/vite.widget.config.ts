import vue from '@vitejs/plugin-vue';
import { resolve } from 'path';
import { defineConfig } from 'vite';
import cssInjectedByJsPlugin from 'vite-plugin-css-injected-by-js';
import { watch } from 'vite-plugin-watch';
import svgLoader from 'vite-svg-loader';

export default defineConfig({
  build: {
    outDir: '../public/widget',
    sourcemap: true,
    emptyOutDir: true,
    copyPublicDir: false,
    assetsInlineLimit: 12288, // 12KB
    rollupOptions: {
      input: [resolve(__dirname, 'js/widget-iframe.ts'), resolve( __dirname, 'js/widget.ts')],
      output: {
        entryFileNames: `[name].js`,
        chunkFileNames: `[name].js`,
        assetFileNames: `[name].[ext]`,
        manualChunks: {
          'faker': ['@faker-js/faker'],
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
  plugins: [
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
      onInit: false,
    }),
    {
      name: 'custom-index',
      configureServer(server) {
        server.middlewares.use((req, _, next) => {
          if (req.url === '/') {
            req.url = '/js/widget.html';
          }
          next();
        });
      },
    },
    cssInjectedByJsPlugin(),
    svgLoader(),
  ],
  optimizeDeps: {
    include: [
      '@faker-js/faker',
      'nodifi-react',
    ],
  },
});
