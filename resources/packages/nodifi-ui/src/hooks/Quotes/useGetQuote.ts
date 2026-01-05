import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { transformQuote } from '../../utils';

export const useGetQuote = (
  id?: string,
  options: { enabled?: boolean; throwOnError?: boolean } = { enabled: true, throwOnError: false }
) => {
  return useQuery({
    queryKey: ['quotes', id],
    queryFn: () => clientApi.get<App.Data.Quotes.QuoteSettingDetailedData, unknown>(`quotes/${id}`),
    enabled: !!id && !!(options.enabled ?? true),
    select: (data) => transformQuote(data),
    placeholderData: keepPreviousData,
    throwOnError: options.throwOnError,
  });
};
