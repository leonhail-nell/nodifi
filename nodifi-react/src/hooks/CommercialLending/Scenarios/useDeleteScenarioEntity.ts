export * from './useScenarios';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

interface DeleteScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
}

export const useDeleteScenarioEntity = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useDeleteScenarioEntity'],
    mutationFn: ({ application, scenario, entity }: DeleteScenarioEntityParams) =>
      client.delete(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
  });
};
