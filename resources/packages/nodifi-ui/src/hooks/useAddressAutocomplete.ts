import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAddressAutocomplete = (addressFragment: string) => {
  return useQuery<Array<App.Google.Data.SimpleAddress>>({
    queryKey: ['address-search', 'autocomplete', addressFragment],
    queryFn: () => clientApi.get('address-search/autocomplete', { addressFragment }),
    enabled: addressFragment.length > 0,
  });
};
