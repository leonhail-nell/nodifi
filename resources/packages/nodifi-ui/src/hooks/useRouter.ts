import { InitialEntry } from '@remix-run/router';
import { RouteObject, createBrowserRouter, createMemoryRouter } from 'react-router-dom';

export const useRouter = (routes: RouteObject[], initialEntries?: InitialEntry[], memoryRouter: boolean = false) => {
  if (memoryRouter) {
    return createMemoryRouter(routes, {
      initialEntries,
    });
  }

  return createBrowserRouter(routes);
};
