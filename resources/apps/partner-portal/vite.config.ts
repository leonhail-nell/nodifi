import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig, loadEnv } from 'vite';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');

  return {
    plugins: [react()],
    build: {
      target: 'esnext',
      sourcemap: env.NODE_ENV === 'development',
      outDir: '../../../public/partner-portal',
      rollupOptions: {
        input: resolve(__dirname, 'src/main.tsx'),
      },
    },
    resolve: {
      alias: {
        '@': resolve(__dirname, './src'),
      },
    },
    test: {
      environment: 'jsdom',
    },
  };
});
