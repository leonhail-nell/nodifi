import federation from '@originjs/vite-plugin-federation';
import react from '@vitejs/plugin-react-swc';
import { defineConfig } from 'vite';

export default defineConfig({
  plugins: [
    react(),
    federation({
      name: 'nodifi',
      filename: 'remoteEntry.js',
      exposes: {
        './NodifiRoutes': './src/routes/exposedNodifiRoutes.routes.tsx',
      },
      shared: [
        'react',
        'react-dom',
        'react-router-dom',
        'use-sync-external-store',
        'use-sync-external-store/shim/index.js',
      ],
    }),
  ],
  build: {
    target: 'esnext',
    outDir: 'modules',
    sourcemap: true,
    emptyOutDir: true,
  },
  resolve: {
    alias: {
      '@': '/src',
    },
  },
});
