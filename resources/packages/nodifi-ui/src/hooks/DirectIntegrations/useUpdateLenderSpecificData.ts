import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { LenderSpecificDataSchemaType } from '../../schemas/LenderSpecificData.schema';
import { ValidationErrorResponse } from '../../types';

interface UpdateLenderSpecificDataRequest {
  application: string;
  data: LenderSpecificDataSchemaType;
}

export const useUpdateLenderSpecificData = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateLenderSpecificDataRequest>({
    mutationFn: ({ application, data }: UpdateLenderSpecificDataRequest) =>
      clientApi.post(`applications/${application}/enablement/direct-integrations/lender-specific-data`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'direct-integrations', 'lender-specific-data'],
      });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'direct-integrations', 'current'],
      });
    },
  });
};
