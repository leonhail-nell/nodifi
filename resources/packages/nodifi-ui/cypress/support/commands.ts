/// <reference types="./component.d.ts" />
import { mount } from 'cypress/react';
import { HttpHandler } from 'msw';
import { handlers } from '../mocks';
import { autocomplete } from './autocomplete-support';
import { clickButton, clickByData, clickByName } from './click-support';
import { worker } from './component';
import { mountRouterComponentForAfx, mountRouterComponentWithContainer } from './component-support';
import { containsExact } from './contains-support';
import { drag } from './drag-support';
import { getByData, getById, getByName } from './get-support';
import { checkboxByName, radioByName } from './radio-support';
import { textBoxField } from './text-box-field-support';

Cypress.Commands.add('mount', mount);

Cypress.Commands.add('worker', (mocks?: HttpHandler[]) => {
  const baseHandlers = handlers;

  const handlerMap = new Map();

  baseHandlers.map((handler) => {
    const key = `${handler.info.method}:${handler.info.path}`;
    handlerMap.set(key, handler);
  });

  mocks?.map((mock) => {
    const key = `${mock.info.method}:${mock.info.path}`;
    handlerMap.set(key, mock);
  });

  worker.use(...handlerMap.values());
});

Cypress.Commands.add('resetWorker', () => {
  worker.resetHandlers();
  cy.worker();
});

Cypress.Commands.add('waitForRipple', { prevSubject: true }, (subject) => {
  return cy
    .wrap(subject)
    .get('.MuiTouchRipple-root span')
    .should('not.exist')
    .then(() => subject);
});

Cypress.Commands.add('waitForSelected', { prevSubject: true }, (subject) => {
  return cy
    .wrap(subject)
    .get('.Mui-selected')
    .should('exist')
    .then(() => subject);
});

Cypress.Commands.add('letItCook', (timeout: number = 1000) => {
  return cy.wait(timeout);
});

Cypress.Commands.add('navigateTo', (route: string) => {
  cy.window().then((win) => {
    const reactRouterHistory = win.routerHistory;
    reactRouterHistory?.navigate(route);
  });
});

Cypress.Commands.add('ignoreHttpErrors', () => {
  Cypress.on('uncaught:exception', () => {
    return false;
  });
});

Cypress.Commands.add('drag', drag);
Cypress.Commands.add('autocomplete', autocomplete);
Cypress.Commands.add('radioByName', radioByName);
Cypress.Commands.add('checkboxByName', checkboxByName);
Cypress.Commands.add('getByName', getByName);
Cypress.Commands.add('getByData', getByData);
Cypress.Commands.add('getById', getById);
Cypress.Commands.add('containsExact', containsExact);
Cypress.Commands.add('clickByName', clickByName);
Cypress.Commands.add('clickByData', clickByData);
Cypress.Commands.add('clickButton', clickButton);
Cypress.Commands.add('textBoxField', textBoxField);
Cypress.Commands.add('mountRouterComponentForAfx', mountRouterComponentForAfx);
Cypress.Commands.add('mountRouterComponentWithContainer', mountRouterComponentWithContainer);
