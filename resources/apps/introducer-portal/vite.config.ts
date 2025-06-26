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
        buildDirectory: 'introducer-portal',
        detectTls: 'introducer-portal.test',
        refresh: true,
      }),
      react(),
    ],
    build: {
      target: 'esnext',
      sourcemap: env.NODE_ENV === 'development',
      outDir: '../../../public/introducer-portal',
      rollupOptions: {
        input: resolve(__dirname, 'src/main.tsx'),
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
