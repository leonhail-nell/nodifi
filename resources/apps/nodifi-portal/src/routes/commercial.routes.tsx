import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ApplicationErrorBoundary } from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router-dom';
import { creditPapersRoutes } from './creditPapers.routes';
import { discoveryRoutes } from './discovery.routes';
import { enquiryRoutes } from './enquiry.routes';
import { feasibilityRoutes } from './feasibility.routes';
import { scenariosRoutes } from './scenarios.routes';

export const commercialRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.applications.application.commercial.path,
    errorElement: <ApplicationErrorBoundary />,
    children: [
      {
        index: true,
        loader: async ({ params: { application } }: LoaderFunctionArgs) =>
          redirect(paths.applications.application.commercial.enquiry.href(application)),
      },
      ...enquiryRoutes(),
      ...discoveryRoutes({ queryClient }),
      ...feasibilityRoutes(),
      ...scenariosRoutes(),
      ...creditPapersRoutes(),
    ],
  },
];
