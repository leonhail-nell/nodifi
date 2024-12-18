import { ContainerProps } from '@mui/material';
import { mount } from 'cypress/react18';
import { HttpHandler } from 'msw';
import { RouteObject } from 'react-router-dom';
import { DragType } from './drag-support';

// Augment the Cypress namespace to include type definitions for
// your custom command.
// Alternatively, can be defined in cypress/support/component.d.ts
// with a <reference path="./component" /> at the top of your spec.
declare global {
  namespace Cypress {
    interface Chainable {
      mount: typeof mount;
      worker: (mocks?: HttpHandler[]) => Chainable;
      resetWorker: () => void;
      drag: (options: DragType) => Chainable;
      radioByName: (name: string, options: string[]) => Chainable;
      checkboxByName: (name: string, options: string[]) => Chainable;
      autocomplete: (name: string, options: { label: string; value: string }[] | string[]) => Chainable;
      getByName: (name: string) => Chainable;
      getByData: (name: string) => Chainable;
      containsExact: (name: string) => Chainable;
      clickByName: (name: string) => Chainable;
      clickByData: (name: string) => Chainable;
      clickButton: (name: string) => Chainable;
      mountRouterComponent: ({
        routeObject,
        initialRoute,
      }: {
        routeObject: () => RouteObject[];
        initialRoute: string;
      }) => Chainable;
      mountRouterComponentWithContainer: ({
        routeObject,
        initialRoute,
        containerProps,
      }: {
        routeObject: () => RouteObject[];
        initialRoute: string;
        containerProps: ContainerProps;
      }) => Chainable;
      waitForRipple: () => Chainable;
      waitForSelected: () => Chainable;
      letItCook: (timeout?: number) => Chainable;
    }
  }
}
