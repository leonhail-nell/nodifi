import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditLenderSubmissionNotesDrawerSchemaType } from '../../schemas';

type useLenderSubmissionNotesRequest = {
  application?: string;
  data: EditLenderSubmissionNotesDrawerSchemaType;
};

export const useUpdateLenderSubmissionNotes = () => {
  return useMutation({
    mutationFn: ({ application, data }: useLenderSubmissionNotesRequest) =>
      clientApi.patch(`applications/${application}/enablement/lender-submission-notes`, data),
  });
};
