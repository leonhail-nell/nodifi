import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { CreateQuote, EditQuoteTemplatePage, QuoteResultsPage, QuotesIndex, QuoteWizardPage } from '../pages';
import { BrokerHubProvider } from '../providers';

export const quotesRoutes = (): RouteObject[] => [
  {
    path: `quotes`,
    errorElement: <ErrorBoundary />,
    element: <BrokerHubProvider />,
    children: [
      {
        index: true,
        element: <QuotesIndex />,
      },
      {
        path: 'create',
        element: <CreateQuote />,
      },
      {
        path: 'wizard',
        element: <QuoteWizardPage />,
      },
      {
        path: 'create/template',
        element: <EditQuoteTemplatePage />,
      },
      {
        path: ':id',
        children: [
          {
            index: true,
            element: <QuoteResultsPage />,
          },
          {
            path: 'edit',
            element: <EditQuoteTemplatePage />,
          },
        ],
      },
    ],
  },
];
