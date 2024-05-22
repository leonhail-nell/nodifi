import { useHttpClientContext } from '@/providers';
import { EditPersonDetailsSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useUpdatePerson = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application?: string;
      person?: string;
      data?: EditPersonDetailsSchemaType;
    }) =>
      client.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['useRoleTree'] });
      queryClient.invalidateQueries({ queryKey: ['usePeople'] });
      queryClient.invalidateQueries({ queryKey: ['usePerson', data.id] });
      queryClient.invalidateQueries({ queryKey: ['useApplicationApplicants', data.applicationGuid] });
      queryClient.invalidateQueries({ queryKey: ['useApplicants', data.applicationGuid] });
    },
  });
};
