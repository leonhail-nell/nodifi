import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DuplicateScenarioParams {
  application?: string;
  scenario?: string;
}

export const useDuplicateScenario = () => {
  return useMutation({
    mutationKey: ['useDuplicateScenario'],
    mutationFn: ({ application, scenario }: DuplicateScenarioParams) =>
      clientApi.post(`applications/${application}/forms/commercial-scenarios/${scenario}/duplicate`),
  });
};
