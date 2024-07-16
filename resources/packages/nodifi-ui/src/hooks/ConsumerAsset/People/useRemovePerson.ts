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
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useApplicants'] });
      queryClient.resetQueries({ queryKey: ['usePerson'] });
      queryClient.resetQueries({ queryKey: ['useOrphanedPeople'] });
      queryClient.resetQueries({ queryKey: ['usePeople'] });
    },
  });
};
