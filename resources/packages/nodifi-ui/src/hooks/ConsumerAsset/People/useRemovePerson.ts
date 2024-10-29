import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type RemovePersonRequest = {
  application: string;
  person: string;
};

export const useRemovePerson = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person }: RemovePersonRequest) =>
      client.patch(`applications/${application}/forms/people/${person}/remove`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'people'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
