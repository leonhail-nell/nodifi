/// <reference types="vitest" />
import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig, loadEnv } from 'vite';
import stripTestIdPlugin from './plugins/vite-strip-testid-plugin';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');
  const envMode = mode.toUpperCase();

  return {
    define: {
      'process.env.NODE_ENV': JSON.stringify(env.NODE_ENV),
      'import.meta.env.VITE_API_URL': JSON.stringify(env[`VITE_${envMode}_API_URL`] || ''),
      'import.meta.env.VITE_OAUTH_DOMAIN': JSON.stringify(env[`VITE_${envMode}_NODIFI_OAUTH_DOMAIN`] || ''),
      'import.meta.env.VITE_OAUTH_CLIENT_ID': JSON.stringify(env[`VITE_${envMode}_NODIFI_OAUTH_CLIENT_ID`] || ''),
    },
    plugins: [react(), stripTestIdPlugin()],
    build: {
      target: 'esnext',
      outDir: 'dist',
      emptyOutDir: true,
      sourcemap: process.env.NODE_ENV === 'development',
      lib: {
        entry: 'src/index.ts',
        formats: ['es'],
      },
      rollupOptions: {
        input: resolve(__dirname, 'src/index.ts'),
        output: {
          entryFileNames: `[name].js`,
          chunkFileNames: `[name].js`,
          assetFileNames: `[name].[ext]`,
        },
        external: [
          'react',
          'react-dom',
          'react-hook-form',
          'react-router-dom',
          '@mui/material',
          '@mui/system',
          '@mui/lab',
          '@mui/icons-material',
          '@mui/x-date-pickers',
          '@mui/x-data-grid',
          '@reactflow',
          '@tiptap/core',
          '@tiptap/react',
          '@tiptap/starter-kit',
          '@tiptap/extension-underline',
          '@tiptap/extension-link',
          '@tiptap/extension-text-align',
          'date-fns',
          'lodash',
          'apexcharts',
          'framer-motion',
          'zod',
        ],
      },
    },
    resolve: {
      extensions: ['.ts', '.tsx', '.js'],
    },
    test: {
      environment: 'jsdom',
    },
  };
});
