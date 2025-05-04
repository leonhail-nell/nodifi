import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';
import { defineConfig, loadEnv } from 'vite';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');
  const folderMode = mode.toLowerCase().replace(/_/g, '-');

  return {
    base: `/${folderMode}-nodifi-inertia/`,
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
    ],
    build: {
      target: 'esnext',
      sourcemap: env.NODE_ENV === 'development',
      outDir: `../../../public/${folderMode}-nodifi-inertia`,
      emptyOutDir: true,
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
