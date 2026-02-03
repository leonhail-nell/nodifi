import react from '@vitejs/plugin-react-swc';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';
import { defineConfig, loadEnv } from 'vite';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');

  return {
    envDir: '../../../',
    plugins: [
      laravel({
        publicDirectory: '../../../public',
        hotFile: '../../../public/hot',
        input: './src/main.tsx',
        buildDirectory: 'nodifi-portal',
        detectTls: 'nodifi-portal.test',
        refresh: true,
      }),
      react(),
    ],
    optimizeDeps: {
      include: ['@mui/material', '@mui/icons-material', '@emotion/react', '@emotion/styled'],
      exclude: [],
      force: false,
    },
    build: {
      target: 'esnext',
      sourcemap: env.NODE_ENV === 'development' ? true : 'hidden',
      outDir: '../../../public/nodifi-portal',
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
