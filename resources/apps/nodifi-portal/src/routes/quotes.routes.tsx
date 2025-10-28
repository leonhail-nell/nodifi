import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { BrokerHubProvider } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';

export const quotesRoutes = (): RouteObject[] => [
  {
    path: paths.quotes.path,
    element: <BrokerHubProvider />,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Quotes/QuotesIndex.page').then(convertModule()),
      },
      {
        path: paths.quotes.create.path,
        lazy: async () => await import('@nodifi/pages/Quotes/CreateQuote.page').then(convertModule()),
      },
      {
        path: paths.quotes.addQuote.path,
        lazy: async () => await import('@nodifi/pages/Quotes/AddQuote.page').then(convertModule()),
      },
      {
        path: paths.quotes.wizard.path,
        lazy: async () => await import('@nodifi/pages/Quotes/QuoteWizard.page').then(convertModule()),
      },
      {
        path: paths.quotes.createTemplate.path,
        lazy: async () => await import('@nodifi/pages/Quotes/EditQuoteTemplate.page').then(convertModule()),
      },
      {
        path: paths.quotes.loanCalculators.path,
        lazy: async () => await import('@nodifi/pages/Quotes/EditQuoteLoanCalculator.page').then(convertModule()),
        children: [
          {
            path: paths.quotes.loanCalculators.calculator.path,
            lazy: async () => await import('@nodifi/pages/Quotes/EditQuoteLoanCalculator.page').then(convertModule()),
          },
        ],
      },
      {
        path: paths.quotes.quote.path,
        children: [
          {
            index: true,
            lazy: async () => await import('@nodifi/pages/Quotes/QuoteResults.page').then(convertModule()),
          },
          {
            path: paths.quotes.quote.edit.path,
            lazy: async () => await import('@nodifi/pages/Quotes/EditQuoteTemplate.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
