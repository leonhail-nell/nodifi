import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditLenderSubmissionNotesDrawerSchemaType } from '../../schemas';

type useLenderSubmissionNotesRequest = {
  application?: string;
  data: EditLenderSubmissionNotesDrawerSchemaType;
};

export const useUpdateLenderSubmissionNotes = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useLenderSubmissionNotesRequest) =>
      clientApi.patch(`applications/${application}/enablement/lender-submission-notes`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'loan-details'] });
    },
  });
};
