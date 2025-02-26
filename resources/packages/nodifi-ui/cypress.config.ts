import codeCoverageTask from '@cypress/code-coverage/task';
import react from '@vitejs/plugin-react';
import { defineConfig } from 'cypress';
import { defineConfig as defineViteConfig } from 'vite';
import istanbul from 'vite-plugin-istanbul';

export default defineConfig({
  component: {
    projectId: '9ub87d',
    specPattern: '**/*.cy.tsx',
    viewportWidth: 1920,
    viewportHeight: 1080,
    experimentalSingleTabRunMode: true,
    experimentalModifyObstructiveThirdPartyCode: true,
    devServerPublicPathRoute: '',
    devServer: {
      framework: 'react',
      bundler: 'vite',
      viteConfig: defineViteConfig({
        plugins: [
          react({
            babel: {
              plugins: ['istanbul'],
            },
          }),
          istanbul({
            include: 'src/*',
            exclude: ['node_modules', 'cypress/'],
            extension: ['.ts', '.tsx'],
            requireEnv: false,
            forceBuildInstrument: true,
          }),
        ],
        resolve: {
          alias: {
            '@': '/src',
            '@cy': '/cypress',
          },
        },
      }),
    },
    // setupNodeEvents(on, config) {
    //   codeCoverageTask(on, config);
    //   return config;
    // },
  },
  watchForFileChanges: false,
  e2e: {
    testIsolation: true,
    setupNodeEvents(on, config) {
      codeCoverageTask(on, config);
      return config;
    },
  },
  retries: {
    runMode: 1,
    openMode: 0,
  },
});
