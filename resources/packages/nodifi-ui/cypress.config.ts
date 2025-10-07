import react from '@vitejs/plugin-react-swc';
import { defineConfig } from 'cypress';
import { defineConfig as defineViteConfig } from 'vite';

export default defineConfig({
  component: {
    projectId: '9ub87d',
    specPattern: '**/*.cy.tsx',
    viewportWidth: 1920,
    viewportHeight: 1080,
    experimentalSingleTabRunMode: true,
    experimentalModifyObstructiveThirdPartyCode: true,
    // @ts-expect-error devServerPublicPathRoute is needed for MSW to work
    devServerPublicPathRoute: '',
    devServer: {
      framework: 'react',
      bundler: 'vite',
      viteConfig: defineViteConfig({
        define: {
          'window.appConfig': JSON.stringify({
            apiUrl: 'http://localhost',
          }),
          'process.env': {
            VSCODE_TEXTMATE_DEBUG: false,
          },
        },
        plugins: [react()],
        optimizeDeps: {
          include: ['@mui/icons-material'],
        },
        resolve: {
          alias: {
            '@cy': '/cypress',
          },
        },
      }),
    },
  },
  watchForFileChanges: false,
  e2e: {
    testIsolation: true,
  },
  retries: {
    runMode: 1,
    openMode: 0,
  },
});
