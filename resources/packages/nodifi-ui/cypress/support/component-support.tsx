import { Container, ContainerProps } from '@mui/material';
import { memo } from 'react';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { useRouter } from '../../src/hooks/useRouter';
import { BaseProvider } from '../../src/providers/BaseProvider';
import { applicationRoutes } from '../../src/tests/cypress/routes/applicationRoutes.routes';
import { assetFinanceExchangeRoutes } from '../../src/tests/cypress/routes/assetFinanceExchange.routes';
import { brokerHubRoutes } from '../../src/tests/cypress/routes/brokerHub.routes';
import { equifaxRoutes } from '../../src/tests/cypress/routes/equifax.routes';
import { nodifiToolsRoutes } from '../../src/tests/cypress/routes/nodifiTools.routes';
import { quotesRoutes } from '../../src/tests/cypress/routes/quotes.routes';
import { referralHubsRoutes } from '../../src/tests/cypress/routes/referralHubs.routes';
import { simpleKYCRoutes } from '../../src/tests/cypress/routes/simpleKYC.routes';
import { systemManagementRoutes } from '../../src/tests/cypress/routes/systemManagementRoutes.routes';
import { application } from '../fixtures';

export type mountRouterComponentWithContainerType = {
  routeObject?: () => RouteObject[];
  initialRoute?: string;
  containerProps?: ContainerProps;
};

export const mountRouterComponentWithContainer = ({ containerProps }: mountRouterComponentWithContainerType) => {
  const Component = memo(() => {
    const router = useRouter(
      [
        ...applicationRoutes(),
        ...referralHubsRoutes(),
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
      <BaseProvider token={'token'}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  });

  return cy.mount(
    <Container {...containerProps} disableGutters>
      <Component />
    </Container>
  );
};

export const mountRouterComponentForAfx = ({ containerProps }: mountRouterComponentWithContainerType) => {
  const Component = memo(() => {
    const router = useRouter([...assetFinanceExchangeRoutes()], [`/v2/applications/${application.get.guid}`], true);

    if (window.Cypress) {
      window.routerHistory = {
        navigate: router.navigate.bind(router), // Bind `navigate` to the router instance
      };
    }

    return (
      <BaseProvider token={'token'} afx={true}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  });

  return cy.mount(
    <Container {...containerProps} disableGutters>
      <Component />
    </Container>
  );
};
