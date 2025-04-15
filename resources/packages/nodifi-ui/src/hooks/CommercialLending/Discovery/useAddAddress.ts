import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditAddressDrawerSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

export const useAddAddress = () => {
  const { client } = useHttpClientContext();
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
    }) => client.post(`applications/${application}/forms/people/${people}/addresses`, { ...data }),
    onSuccess: (_, { application, people }) => {
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.people.show(application, people),
      });
    },
  });
};
