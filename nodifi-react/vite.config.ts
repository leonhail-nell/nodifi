import federation from '@originjs/vite-plugin-federation';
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
    federation({
      name: 'nodifi-react',
      filename: 'remoteEntry.js',
      exposes: {
        './BrokerHub': './src/features/BrokerHub/BrokerHub.component.tsx',
        './withBaseProviders': './src/utils/common/withBaseProviders.tsx',
      },
      shared: [],
    }),
  ],
  test: {
    include: ['src/**/*.{test,spec}.?(c|m)[jt]s?(x)'],
  },
  build: {
    target: 'esnext',
    outDir: 'build',
    sourcemap: true,
    emptyOutDir: true,
    copyPublicDir: false,
    lib: {
      entry: resolve(__dirname, 'src/index.ts'),
      formats: ['es'],
    },
    rollupOptions: {
      input: resolve(__dirname, 'src/index.ts'),
      output: {
        entryFileNames: `[name].js`,
        chunkFileNames: `[name].js`,
        assetFileNames: `[name].[ext]`,
      },
      external: ['nodifi-inertia', 'react', 'react-dom', 'react-router-dom', 'msw', '@faker-js/faker'],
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
      'react',
      'react-dom',
      'react-route-dom',
      'msw',
      '@emotion/react',
      '@emotion/styled',
      '@mui/material/Unstable_Grid2',
    ],
  },
});
