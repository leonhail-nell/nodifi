/// <reference types="vitest" />
import react from '@vitejs/plugin-react-swc';
import { resolve } from 'path';
import { defineConfig } from 'vite';
import dts from 'vite-plugin-dts';

export default defineConfig({
  plugins: [
    react(),
    dts({
      rollupTypes: true,
      tsconfigPath: './tsconfig.json',
    }),
  ],
  test: {
    environment: 'jsdom',
  },
  build: {
    target: 'esnext',
    outDir: 'build',
    emptyOutDir: false,
    sourcemap: true,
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
          'mui-material': ['@mui/material'],
          'framer-motion': ['framer-motion'],
          'date-fns': ['date-fns'],
          'react-apexcharts': ['react-apexcharts'],
          lodash: ['lodash'],
        },
      },
      external: ['react', 'react-dom', 'react-router-dom'],
    },
  },
  resolve: {
    alias: {
      '@': '/src',
    },
  },
  optimizeDeps: {
    include: [
      '@mui/material',
      '@mui/icons-material',
      '@mui/x-data-grid',
      'moment',
      'react',
      'react-dom',
      'react-router-dom',
      '@faker-js/faker',
      '@mui/material/Unstable_Grid2',
    ],
  },
});
