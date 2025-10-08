import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

interface applicationQuoteLoaderProps {
  queryClient: QueryClient;
  application?: string;
  quote?: string;
}

export const applicationQuoteLoader = async ({ queryClient, application, quote }: applicationQuoteLoaderProps) => {
  const appQuote = await queryClient.fetchQuery<App.Enablement.Quotes.Data.Responses.ApplicationQuoteData>({
    queryKey: queryKeys.applications.enablement.quote(application ?? '', quote ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/enablement/quotes/${quote}`),
  });

  if (appQuote?.loanCalculator) {
    return redirect(paths.applications.application.quotes.quote.loanCalculator.href(application, quote));
  }

  return redirect(paths.applications.application.quotes.quote.lenderComparison.href(application, quote));
};
