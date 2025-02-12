import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateScenarioSecurityParams {
  application?: string;
  scenario?: string;
  security?: number;
  data?: {
    businesses: string[];
    people: string[];
    description: string;
    comments: string;
  };
}

export const useUpdateScenarioSecurity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenarioSecurity'],
    mutationFn: ({ application, scenario, security, data }: UpdateScenarioSecurityParams) =>
      client.patch(`applications/${application}/forms/commercial-scenarios/${scenario}/securities/${security}`, data),
    onSuccess: (_, { application, scenario }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
      });
    },
  });
};
