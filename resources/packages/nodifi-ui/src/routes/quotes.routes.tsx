import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  AddQuote,
  CreateQuote,
  EditQuoteLoanCalculator,
  EditQuoteTemplatePage,
  QuoteResultsPage,
  QuotesIndex,
  QuoteWizardPage,
} from '../pages';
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
        path: 'add-quote',
        element: <AddQuote />,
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
        path: 'loan-calculators',
        element: <EditQuoteLoanCalculator />,
        children: [
          {
            path: ':id',
            element: <EditQuoteLoanCalculator />,
          },
        ],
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
