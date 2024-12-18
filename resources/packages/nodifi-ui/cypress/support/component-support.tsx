import { Container, ContainerProps } from '@mui/material';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { useRouter } from '../../src/hooks';
import { BaseProvider } from '../../src/providers';
import './commands';

export const mountRouterComponent = ({
  routeObject,
  initialRoute,
}: {
  routeObject: () => RouteObject[];
  initialRoute: string;
}) => {
  const Component = () => {
    const router = useRouter(routeObject(), [initialRoute], true);

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  return cy.mount(<Component />);
};

export const mountRouterComponentWithContainer = ({
  routeObject,
  initialRoute,
  containerProps,
}: {
  routeObject: () => RouteObject[];
  initialRoute: string;
  containerProps: ContainerProps;
}) => {
  const Component = () => {
    const router = useRouter(routeObject(), [initialRoute], true);

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  return cy.mount(
    <Container {...containerProps}>
      <Component />
    </Container>
  );
};
