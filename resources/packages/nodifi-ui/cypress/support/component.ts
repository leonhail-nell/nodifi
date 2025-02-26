import '@cypress/code-coverage/support';
import '../../src/globals.css';
import './commands';

import { setupWorker } from 'msw/browser';

export const worker = setupWorker();

beforeEach(() => {
  cy.mountRouterComponentWithContainer({
    containerProps: {
      sx: {
        maxWidth: '100vw !important',
        height: '100vh',
      },
    },
  });
});

Cypress.on('test:before:run:async', async () => {
  await worker.start();
  cy.worker();
});
