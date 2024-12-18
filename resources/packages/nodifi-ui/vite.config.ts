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
  test: {
    environment: 'jsdom',
  },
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
        manualChunks: {
          apexcharts: ['apexcharts', 'react-apexcharts'],
          framermotion: ['framer-motion'],
          lodash: ['lodash'],
          mui: [
            '@mui/system',
            '@mui/material',
            '@mui/lab',
            '@mui/x-date-pickers',
            '@mui/x-data-grid',
            '@mui/icons-material',
          ],
          reactflow: ['reactflow'],
          tiptap: [
            '@tiptap/react',
            '@tiptap/extension-underline',
            '@tiptap/extension-link',
            '@tiptap/extension-text-align',
            '@tiptap/starter-kit',
          ],
        },
      },
      external: ['react', 'react-dom', 'react-router-dom'],
    },
  },
  resolve: {
    alias: {
      '@': '/src',
      '@cy': '/cypress',
    },
  },
});
