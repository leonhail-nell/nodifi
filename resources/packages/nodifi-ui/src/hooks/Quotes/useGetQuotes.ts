import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

export interface useGetQuotesParams {
  filter?: string;
  page?: number;
  rowsPerPage?: number;
}

export const useGetQuotes = ({ filter, page, rowsPerPage }: useGetQuotesParams) => {
  return useQuery<Paginator<App.Quotes.Data.StandaloneQuoteIndexData>>({
    queryKey: ['quotes', filter, page, rowsPerPage],
    queryFn: async () => {
      return await clientApi.get('standalone-quotes', {
        filter,
        page,
        per_page: rowsPerPage,
      });
    },
  });
};
