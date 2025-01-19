/// <reference types="vitest" />
import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig } from 'vite';
import dts from 'vite-plugin-dts';
import istanbul from 'vite-plugin-istanbul';
import stripTestIdPlugin from './plugins/vite-strip-testid-plugin';

export default defineConfig({
  plugins: [
    react(),
    dts({
      rollupTypes: true,
      tsconfigPath: './tsconfig.json',
    }),
    stripTestIdPlugin(),
    istanbul({
      include: 'src/*',
      exclude: ['node_modules', 'cypress/'],
      extension: ['.tsx'],
      requireEnv: true,
    }),
  ],
  envDir: '../../../',
  build: {
    target: 'esnext',
    outDir: 'build',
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
      treeshake: 'smallest',
      cache: true,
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
    alias: {
      '@': '/src',
      '@cy': '/cypress',
    },
  },
  test: {
    environment: 'jsdom',
  },
});
