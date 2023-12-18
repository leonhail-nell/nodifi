import federation from '@originjs/vite-plugin-federation';
import react from '@vitejs/plugin-react-swc';
import { defineConfig } from 'vite';

export default defineConfig({
  plugins: [
    react(),
    federation({
      name: 'nodifi-react',
      filename: 'remoteEntry.js',
      exposes: {
        './BrokerHub': './src/features/BrokerHub/BrokerHub.component',
        './BaseProvider': './src/providers/BaseProvider',
      },
      shared: ['react', 'react-dom', 'react-router-dom'],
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
