import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CopyAddressHistoryParams {
  application: string;
  people: string;
  personId?: string;
}

export const useCopyAddressHistory = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, personId }: CopyAddressHistoryParams) =>
      clientApi.post(`applications/${application}/forms/people/${people}/copy-address-history`, { personId }),
    onSuccess: (_, { application, people }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.show(application, people),
      });
    },
  });
};
