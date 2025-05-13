import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type CreateSubmissionAcknowledgementsRequest = {
  application: string;
  terms: string[];
};

export const useCreateSubmissionAcknowledgements = () => {
  return useMutation({
    mutationFn: ({ application, terms }: CreateSubmissionAcknowledgementsRequest) =>
      clientApi.post(`applications/${application}/enablement/submission-acknowledgements`, terms),
  });
};
