import '@cypress/code-coverage/support';
import 'cypress-real-events';
import '../../src/globals.css';
import './commands';

import { setupWorker } from 'msw/browser';

Cypress.config('viewportWidth', 1280);
Cypress.config('viewportHeight', 800);

export const worker = setupWorker();

Cypress.on('test:before:run:async', async () => {
  await worker.start();
  cy.worker();
});
