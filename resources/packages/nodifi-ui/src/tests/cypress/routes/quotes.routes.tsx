import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { BrokerHubProvider } from '../../../providers';
import { AddQuote } from '../pages/Quotes/AddQuote.page';
import { CreateQuote } from '../pages/Quotes/CreateQuote.page';
import { EditQuoteLoanCalculator } from '../pages/Quotes/EditQuoteLoanCalculator.page';
import { EditQuoteTemplatePage } from '../pages/Quotes/EditQuoteTemplate.page';
import { QuoteResultsPage } from '../pages/Quotes/QuoteResults.page';
import { QuotesIndex } from '../pages/Quotes/QuotesIndex.page';
import { QuoteWizardPage } from '../pages/Quotes/QuoteWizard.page';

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
