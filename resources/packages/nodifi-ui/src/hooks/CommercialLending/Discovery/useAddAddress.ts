import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditAddressDrawerSchemaType } from '../../../schemas';

export const useAddAddress = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      people,
      data,
    }: {
      application: string;
      people: string;
      data?: EditAddressDrawerSchemaType;
    }) => clientApi.post(`applications/${application}/forms/people/${people}/addresses`, { ...data }),
    onSuccess: (_, { application, people }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.addressesIndex(application, people),
      });
    },
  });
};
