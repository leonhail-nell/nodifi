import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useAddressDetails = (
  addressUpdate: (address: App.Google.Data.AutocompleteAddress | undefined) => void
) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['address-details'],
    mutationFn: (placeId: string) =>
      client.get<App.Google.Data.AutocompleteAddress, { placeId: string }>('address-search/address-details', {
        placeId,
      }),
    onSuccess: (data) => addressUpdate(data),
  });
};
