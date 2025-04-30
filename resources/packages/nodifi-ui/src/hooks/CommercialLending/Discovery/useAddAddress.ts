import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditAddressDrawerSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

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
        queryKey: QueryKeys.applications.forms.people.show(application, people),
      });
    },
  });
};
