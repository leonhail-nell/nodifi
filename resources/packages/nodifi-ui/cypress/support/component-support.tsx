import { application } from '@cy/fixtures';
import { Container, ContainerProps } from '@mui/material';
import { memo } from 'react';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { useRouter } from '../../src/hooks/common/useRouter';
import { BaseProvider } from '../../src/providers/BaseProvider';
import { applicationRoutes } from '../../src/routes/applicationRoutes.routes';
import { assetFinanceExchange } from '../../src/routes/assetFinanceExchange.routes';
import { brokerHubRoutes } from '../../src/routes/brokerHub.routes';
import { equifaxRoutes } from '../../src/routes/equifax.routes';
import { nodifiToolsRoutes } from '../../src/routes/nodifiTools.routes';
import { quotesRoutes } from '../../src/routes/quotes.routes';
import { simpleKYCRoutes } from '../../src/routes/simpleKYC.routes';
import { systemManagementRoutes } from '../../src/routes/systemManagementRoutes.routes';
import { referralHubsRoutes } from '../../src/routes/referralHubs.routes';

export type mountRouterComponentWithContainerType = {
  routeObject?: () => RouteObject[];
  initialRoute?: string;
  containerProps?: ContainerProps;
};

export const mountRouterComponentWithContainer = ({
  containerProps,
}: mountRouterComponentWithContainerType) => {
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
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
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

export const mountRouterComponentForAfx = ({
  containerProps,
}: mountRouterComponentWithContainerType) => {
  const Component = memo(() => {
    const router = useRouter(
      [
        ...assetFinanceExchange(),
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
      <BaseProvider apiUrl={'http://localhost/'} token={''} afx={true}>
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
