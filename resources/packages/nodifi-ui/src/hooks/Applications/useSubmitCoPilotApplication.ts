import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useSubmitCoPilotApplicationRequest = {
  application?: string;
};

export const useSubmitCoPilotApplication = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useSubmitCoPilotApplicationRequest) =>
      client.post(`applications/${application}/enablement/submit-copilot`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
