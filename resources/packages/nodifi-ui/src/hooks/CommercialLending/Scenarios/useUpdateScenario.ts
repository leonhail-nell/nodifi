import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditScenarioSchemaType } from '../../../schemas';

interface UpdateScenarioParams {
  application?: string;
  scenario?: string;
  data: EditScenarioSchemaType;
}

export const useUpdateScenario = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenario'],
    mutationFn: ({ application, scenario, data }: UpdateScenarioParams) =>
      client.patch(`applications/${application}/forms/commercial-scenarios/${scenario}`, {
        ...data,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'commercial-scenarios'] });
    },
  });
};
