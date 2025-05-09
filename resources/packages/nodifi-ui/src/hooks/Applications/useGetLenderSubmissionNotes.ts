import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetLenderSubmissionNotes = (
  application?: string,
  enabled: boolean = true,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery<App.Enablement.Data.Responses.LenderSubmissionNotesData>({
    queryKey: ['lender-submission-notes'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/lender-submission-notes`),
    enabled: !!application && enabled,
    ...options,
  });
};
