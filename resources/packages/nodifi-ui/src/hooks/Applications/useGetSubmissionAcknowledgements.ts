import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

type SubmissionAcknowledgementsErrorResponseType = {
  response?: {
    data?: {
      errors?: {
        [key: string]: string[];
      };
    };
  };
};

export const useGetSubmissionAcknowledgements = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<
    App.Enablement.Data.Responses.SubmissionAcknowledgementsData,
    SubmissionAcknowledgementsErrorResponseType
  >({
    queryKey: ['applications', application, 'enablement', 'submission-acknowledgements'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/submission-acknowledgements`),
    enabled: !!application,
    ...options,
  });
};
