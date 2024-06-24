import { transformRequest } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { EditScenarioEntitySchemaType } from '@/schemas';
import { HTTP_METHODS } from '@/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CreateScenarioEntityParams {
  application?: string;
  scenario?: string;
  data?: EditScenarioEntitySchemaType;
}

export const useCreateScenarioEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateScenarioEntity'],
    mutationFn: ({ application, scenario, data }: CreateScenarioEntityParams) =>
      client.post(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities`,
        transformRequest(data, HTTP_METHODS.POST)
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useScenario'] });
      queryClient.invalidateQueries({ queryKey: ['useScenarioEntity'] });
      queryClient.invalidateQueries({ queryKey: ['getDebtServicingRatios'] });
    },
  });
};
