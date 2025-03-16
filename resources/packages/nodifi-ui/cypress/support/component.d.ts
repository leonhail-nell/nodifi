import { mount } from 'cypress/react';
import { HttpHandler } from 'msw';
import { RouterNavigateOptions, To } from 'react-router-dom';
import { mountRouterComponentWithContainerType } from './component-support';
import { DragType } from './drag-support';

// Augment the Cypress namespace to include type definitions for
// your custom command.
// Alternatively, can be defined in cypress/support/component.d.ts
// with a <reference path="./component" /> at the top of your spec.
declare global {
  interface Window {
    routerHistory: { navigate: (to: To | null, opts?: RouterNavigateOptions) => Promise<void> };
    Cypress: Cypress.Cypress;
  }
  namespace Cypress {
    interface Chainable {
      mount: typeof mount;
      worker: (mocks?: HttpHandler[]) => Chainable;
      resetWorker: () => void;
      ignoreHttpErrors: () => void;
      drag: (options: DragType) => Chainable;
      radioByName: (name: string, options: string[]) => Chainable;
      textBoxField: (name: string) => Chainable;
      checkboxByName: (name: string, options: string[]) => Chainable;
      autocomplete: (name: string, options: { label: string; value: string }[] | string[]) => Chainable;
      getByName: (name: string) => Chainable;
      getByData: (name: string) => Chainable;
      getById: (name: string) => Chainable;
      containsExact: (name: string) => Chainable;
      clickByName: (name: string) => Chainable;
      clickByData: (name: string) => Chainable;
      clickById: (name: string) => Chainable;
      clickButton: (name: string) => Chainable;
      mountRouterComponentWithContainer: ({ containerProps }: mountRouterComponentWithContainerType) => Chainable;
      mountRouterComponentForAfx: ({ containerProps }: mountRouterComponentWithContainerType) => Chainable;
      waitForRipple: () => Chainable;
      waitForSelected: () => Chainable;
      letItCook: (timeout?: number) => Chainable;
      navigateTo: (route: string) => Chainable;
    }
  }
}
