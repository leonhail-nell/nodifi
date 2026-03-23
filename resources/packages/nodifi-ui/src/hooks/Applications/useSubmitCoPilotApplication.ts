import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

type UseSubmitCoPilotApplicationRequest = {
  application?: string;
};

export const useSubmitCoPilotApplication = () => {
  return useMutation<
    App.Data.Applications.ApplicationData,
    AxiosError<ValidationErrorResponse>,
    UseSubmitCoPilotApplicationRequest
  >({
    mutationFn: ({ application }: UseSubmitCoPilotApplicationRequest) =>
      clientApi.post(`applications/${application}/enablement/submit-copilot`),
  });
};
