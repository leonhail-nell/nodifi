import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface CopyAddressHistoryParams {
  application: string;
  people: string;
  personId?: string;
}

export const useCopyAddressHistory = () => {
  return useMutation({
    mutationFn: ({ application, people, personId }: CopyAddressHistoryParams) =>
      clientApi.post(`applications/${application}/forms/people/${people}/copy-address-history`, { personId }),
  });
};
