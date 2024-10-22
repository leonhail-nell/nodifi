import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAddressAutocomplete = (addressFragment: string) => {
  const { client } = useHttpClientContext();

  return useQuery<Array<App.Google.Data.SimpleAddress>>({
    queryKey: ['address-search', 'autocomplete', addressFragment],
    queryFn: () => client.get('address-search/autocomplete', { addressFragment }),
    enabled: addressFragment.length > 0,
  });
};
