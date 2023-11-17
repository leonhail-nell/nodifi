import { ComponentType, FC } from 'react';
import { MemoryRouter } from 'react-router-dom';

export const withMemoryRouter = <P extends object>(Component: ComponentType<P>, initialRoutes: string[]): FC<P> => {
  return (props: P) => (
    <MemoryRouter initialEntries={initialRoutes}>
      <Component {...props} />
    </MemoryRouter>
  );
};
