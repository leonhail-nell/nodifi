import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateDealNoteRequest = {
  deal: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateDealNote = () => {
  return useMutation({
    mutationFn: ({ deal, note, data }: useUpdateDealNoteRequest) =>
      clientApi.patch(`deals/${deal}/notes/${note}`, data),
  });
};
