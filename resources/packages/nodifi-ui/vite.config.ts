/// <reference types="vitest" />
import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig } from 'vite';
import stripTestIdPlugin from './plugins/vite-strip-testid-plugin';

export default defineConfig({
  plugins: [react(), stripTestIdPlugin()],
  envDir: '../../../',
  build: {
    target: 'esnext',
    outDir: 'dist',
    emptyOutDir: false,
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
      external: ['react', 'react-dom', 'react-hook-form'],
    },
  },
  resolve: {
    extensions: ['.ts', '.tsx', '.js'],
    alias: {
      '@': '/src',
      '@cy': '/cypress',
    },
  },
  test: {
    environment: 'jsdom',
  },
});
