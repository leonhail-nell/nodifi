import { application } from '@cy/fixtures';
import { Container, ContainerProps } from '@mui/material';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { useRouter } from '../../src/hooks/common/useRouter';
import { BaseProvider } from '../../src/providers/BaseProvider';
import { applicationRoutes } from '../../src/routes/applicationRoutes.routes';
import { brokerHubRoutes } from '../../src/routes/brokerHub.routes';
import { equifaxRoutes } from '../../src/routes/equifax.routes';
import { nodifiToolsRoutes } from '../../src/routes/nodifiTools.routes';
import { quotesRoutes } from '../../src/routes/quotes.routes';
import { simpleKYCRoutes } from '../../src/routes/simpleKYC.routes';
import { systemManagementRoutes } from '../../src/routes/systemManagementRoutes.routes';



export type mountRouterComponentWithContainerType = {
  routeObject?: () => RouteObject[];
  initialRoute?: string;
  containerProps?: ContainerProps;
};

export const mountRouterComponentWithContainer = ({ containerProps }: mountRouterComponentWithContainerType) => {
  const Component = () => {
    const router = useRouter(
      [
        ...applicationRoutes(),
        ...brokerHubRoutes(),
        ...equifaxRoutes(),
        ...nodifiToolsRoutes(),
        ...quotesRoutes(),
        ...simpleKYCRoutes(),
        ...systemManagementRoutes(),
      ],
      [`/v2/applications/${application.get.guid}`],
      true
    );

    if (window.Cypress) {
      window.routerHistory = {
        navigate: router.navigate.bind(router), // Bind `navigate` to the router instance
      };
    }

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  return cy.mount(
    <Container {...containerProps} disableGutters>
      <Component />
    </Container>
  );
};
