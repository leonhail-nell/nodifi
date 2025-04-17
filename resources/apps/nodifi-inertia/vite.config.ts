import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';
import { defineConfig, loadEnv } from 'vite';
import { watch } from 'vite-plugin-watch';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');

  return {
    define: {
      'process.env.NODE_ENV': JSON.stringify(env.NODE_ENV),
    },
    plugins: [
      laravel({
        publicDirectory: '../../../public',
        hotFile: '../../../public/hot',
        input: './src/app.ts',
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
        pattern: '../../../app/{Data,Enums}/**/*.php',
        command: 'cd ../../../ && php artisan app:generate-typescript',
        onInit: true,
      }),
      watch({
        pattern: '../../../routes/*.php',
        command: 'cd ../../../ && php artisan trail:generate',
        onInit: true,
      }),
    ],
    build: {
      target: 'esnext',
      sourcemap: env.NODE_ENV === 'development',
      outDir: '../../../public/build',
      rollupOptions: {
        input: resolve(__dirname, 'src/app.ts'),
        output: {
          entryFileNames: `[name].[hash].js`,
          chunkFileNames: `[name].[hash].js`,
          assetFileNames: `[name].[hash].[ext]`,
          manualChunks: {
            nodififeatures: ['@nodifi/features'],
          },
        },
      },
    },
    resolve: {
      alias: {
        '@': '/src',
      },
    },
    test: {
      include: ['src/test/**/*.{test,spec}.?(c|m)[jt]s?(x)'],
    },
  };
});
