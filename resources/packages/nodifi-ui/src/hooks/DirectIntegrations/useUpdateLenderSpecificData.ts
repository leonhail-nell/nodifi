import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { LenderSpecificDataSchemaType } from '../../schemas/LenderSpecificData.schema';
import { ValidationErrorResponse } from '../../types';

interface UpdateLenderSpecificDataRequest {
  application: string;
  data: LenderSpecificDataSchemaType;
}

export const useUpdateLenderSpecificData = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateLenderSpecificDataRequest>({
    mutationFn: ({ application, data }: UpdateLenderSpecificDataRequest) =>
      clientApi.post(`applications/${application}/enablement/direct-integrations/lender-specific-data`, data),
  });
};
