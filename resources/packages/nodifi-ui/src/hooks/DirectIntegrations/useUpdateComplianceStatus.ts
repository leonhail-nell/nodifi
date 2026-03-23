import { clientApi } from '@nodifi/client-api';
import { TypeOfEnablementDirectIntegrationsEnumsComplianceTerm } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

interface UpdateComplianceStatusRequests {
  application: string;
  data: {
    personId: string;
    term: TypeOfEnablementDirectIntegrationsEnumsComplianceTerm;
    accepted: boolean;
  };
}

export const useUpdateComplianceStatus = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateComplianceStatusRequests>({
    mutationFn: ({ application, data }: UpdateComplianceStatusRequests) =>
      clientApi.post(`applications/${application}/enablement/direct-integrations/compliance-status`, data),
  });
};
