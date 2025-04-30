import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditScenarioSchemaType } from '../../../schemas';

interface UpdateScenarioParams {
  application?: string;
  scenario?: string;
  data: EditScenarioSchemaType;
}

export const useUpdateScenario = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenario'],
    mutationFn: ({ application, scenario, data }: UpdateScenarioParams) =>
      clientApi.patch(`applications/${application}/forms/commercial-scenarios/${scenario}`, {
        ...data,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
