import { InitialEntry, RouteObject, createBrowserRouter, createMemoryRouter } from 'react-router';

export const useRouter = (routes: RouteObject[], initialEntries?: InitialEntry[], memoryRouter: boolean = false) => {
  if (memoryRouter) {
    return createMemoryRouter(routes, {
      initialEntries,
    });
  }

  return createBrowserRouter(routes);
};
