import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { useHttpClientContext } from '../../providers';
import { ValidationErrorResponse } from '../../types';

type UseSubmitCoPilotApplicationRequest = {
  application?: string;
};

export const useSubmitCoPilotApplication = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation<
    App.Data.Applications.ApplicationData,
    AxiosError<ValidationErrorResponse>,
    UseSubmitCoPilotApplicationRequest
  >({
    mutationFn: ({ application }: UseSubmitCoPilotApplicationRequest) =>
      client.post(`applications/${application}/enablement/submit-copilot`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
