import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditScenarioSchemaType } from '../../../schemas';

interface UpdateScenarioParams {
  application?: string;
  scenario?: string;
  data: EditScenarioSchemaType;
}

export const useUpdateScenario = () => {
  return useMutation({
    mutationKey: ['useUpdateScenario'],
    mutationFn: ({ application, scenario, data }: UpdateScenarioParams) =>
      clientApi.patch(`applications/${application}/forms/commercial-scenarios/${scenario}`, {
        ...data,
      }),
  });
};
