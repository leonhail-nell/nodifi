import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';

interface CreateScenarioEntityParams {
  application?: string;
  scenario?: string;
  businessId?: string;
  personId?: string;
}

export const useCreateScenarioEntity = () => {
  const queryClient = useQueryClient();

  return useMutation<
    App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData,
    AxiosError,
    CreateScenarioEntityParams
  >({
    mutationKey: ['useCreateScenarioEntity'],
    mutationFn: ({ application, scenario, businessId, personId }: CreateScenarioEntityParams) =>
      clientApi.post(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities`,
        {
          businessId,
          personId,
        }
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
