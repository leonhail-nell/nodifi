import federation from '@originjs/vite-plugin-federation';
import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig } from 'vite';

export default defineConfig({
  plugins: [
    react(),
    federation({
      name: 'nodifi',
      filename: 'remoteEntry.js',
      exposes: {
        './NodifiRoutes': './src/test/cypress/routes/exposedNodifiRoutes.routes.tsx',
      },
      shared: [
        'react',
        'react-dom',
        'react-router-dom',
        'use-sync-external-store',
        'use-sync-external-store/shim/index.js',
        '@mui/material',
        '@mui/system',
        '@mui/x-data-grid',
        '@mui/x-date-pickers',
      ],
    }),
  ],
  build: {
    rollupOptions: {
      input: resolve(__dirname, 'src/index.ts'),
    },
    target: 'esnext',
    outDir: 'modules',
    sourcemap: process.env.NODE_ENV === 'development',
    emptyOutDir: true,
  },
  resolve: {
    alias: {
      '@': '/src',
    },
  },
});
