// ***********************************************************
// This example support/component.ts is processed and
// loaded automatically before your test files.
//
// This is a great place to put global configuration and
// behavior that modifies Cypress.
//
// You can change the location of this file or turn off
// automatically serving support files with the
// 'supportFile' configuration option.
//
// You can read more here:
// https://on.cypress.io/configuration
// ***********************************************************

// Import commands.js using ES2015 syntax:
import './commands';

// Alternatively you can use CommonJS syntax:
// require('./commands')

import { mount } from 'cypress/react18';
import { HttpResponse, http } from 'msw';
import { UserDataFactory } from '../../src/utils/Factories/data/userDataFactory';
import * as MockService from '../../src/utils/Services/mock.service';

// Augment the Cypress namespace to include type definitions for
// your custom command.
// Alternatively, can be defined in cypress/support/component.d.ts
// with a <reference path="./component" /> at the top of your spec.
declare global {
  namespace Cypress {
    interface Chainable {
      mount: typeof mount;
      mockEndpoint: (mocks: object[]) => void;
      resetMockService: () => void;
    }
  }
}

Cypress.config('viewportWidth', 1280);
Cypress.config('viewportHeight', 800);

Cypress.Commands.add('mount', mount);

Cypress.on('test:before:run:async', async () => {
  await MockService.startMockService();
});

MockService.mockEndpoint([
  http.get('http://localhost/users/current-user', () => HttpResponse.json(UserDataFactory.testAdmin().create())),
]);

Cypress.Commands.add('mockEndpoint', (mocks: any) => {
  MockService.mockEndpoint(mocks);
});

Cypress.Commands.add('resetMockService', () => {
  MockService.resetHandlers();
});
