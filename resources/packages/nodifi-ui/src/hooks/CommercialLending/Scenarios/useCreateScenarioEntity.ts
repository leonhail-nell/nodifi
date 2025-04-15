import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { useHttpClientContext } from '../../../providers';

interface CreateScenarioEntityParams {
  application?: string;
  scenario?: string;
  businessId?: string;
}

export const useCreateScenarioEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation<
    App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData,
    AxiosError,
    CreateScenarioEntityParams
  >({
    mutationKey: ['useCreateScenarioEntity'],
    mutationFn: ({ application, scenario, businessId }: CreateScenarioEntityParams) =>
      client.post(`applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities`, {
        businessId,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
