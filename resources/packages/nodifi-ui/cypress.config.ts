import react from '@vitejs/plugin-react';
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
          'import.meta.env.VITE_OAUTH_DOMAIN': JSON.stringify('http://localhost/'),
          'import.meta.env.VITE_OAUTH_CLIENT_ID': JSON.stringify('0'),
          'import.meta.env.VITE_API_URL': JSON.stringify('http://localhost/'),
        },
        plugins: [react()],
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
