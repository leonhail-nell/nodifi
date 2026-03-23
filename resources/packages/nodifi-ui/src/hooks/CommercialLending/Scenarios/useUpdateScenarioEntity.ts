import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditScenarioEntitySchemaType } from '../../../schemas';
import { HTTP_METHOD, HTTP_METHODS } from '../../../types';

const transformRequest = (
  data: UpdateScenarioEntityParams['data'],
  method: Extract<HTTP_METHOD, 'POST' | 'PATCH'> = HTTP_METHODS.PATCH
) => {
  return {
    ...data,
    ...(method === HTTP_METHODS.PATCH ? { businessId: undefined } : { businessId: data?.businessId }),
    facilities: data?.facilities.map((facility) => ({
      ...facility,
      lender: facility.lender?.label,
      securedBy: facility.securedBy.map((s) => s.key),
    })),
  };
};

interface UpdateScenarioEntityParams {
  application?: string;
  scenario?: string;
  entity?: string;
  data?: EditScenarioEntitySchemaType;
}

export const useUpdateScenarioEntity = () => {
  return useMutation({
    mutationKey: ['useUpdateScenarioEntity'],
    mutationFn: ({ application, scenario, entity, data }: UpdateScenarioEntityParams) =>
      clientApi.patch(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`,
        transformRequest(data, HTTP_METHODS.PATCH)
      ),
  });
};
