import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useAddressDetails = (
  addressUpdate: (address: App.Google.Data.AutocompleteAddress | undefined) => void
) => {
  return useMutation({
    mutationKey: ['address-details'],
    mutationFn: (placeId: string) =>
      clientApi.get<App.Google.Data.AutocompleteAddress, { placeId: string }>('address-search/address-details', {
        placeId,
      }),
    onSuccess: (data) => addressUpdate(data),
  });
};
