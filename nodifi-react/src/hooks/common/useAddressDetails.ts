import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAddressDetails = (placeId: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Google.Data.AutocompleteAddress>({
    queryKey: ['address-details', placeId],
    queryFn: () => client.get('address-search/address-details', { placeId }),
  });
};
