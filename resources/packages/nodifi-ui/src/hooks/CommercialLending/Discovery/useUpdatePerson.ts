import { useHttpClientContext } from '@/providers';
import { EditPersonDetailsSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdatePerson = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdatePerson = ({ onSuccess, onError }: useUpdatePerson = {}) => {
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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'people'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
