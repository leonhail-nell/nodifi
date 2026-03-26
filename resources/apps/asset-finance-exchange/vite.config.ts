import react from '@vitejs/plugin-react-swc';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';
import { defineConfig } from 'vite';

export default defineConfig(() => {
  return {
    envDir: '../../../',
    plugins: [
      laravel({
        publicDirectory: '../../../public',
        hotFile: '../../../public/hot',
        input: './src/main.tsx',
        buildDirectory: 'asset-finance-exchange',
        detectTls: 'asset-finance-exchange.test',
        refresh: true,
      }),
      react(),
    ],
    build: {
      target: 'esnext',
      sourcemap: 'hidden' as const,
      outDir: '../../../public/asset-finance-exchange',
      rollupOptions: {
        input: resolve(__dirname, 'src/main.tsx'),
        output: {
          entryFileNames: `[name].[hash].js`,
          chunkFileNames: `[name].[hash].js`,
          assetFileNames: `[name].[hash].[ext]`,
        },
      },
    },
    resolve: {
      alias: {
        '@': resolve(__dirname, 'src'),
      },
    },
    test: {
      environment: 'jsdom',
    },
  };
});
