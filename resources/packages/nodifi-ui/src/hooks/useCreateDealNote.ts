import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateDealNoteParams = {
  deal: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateDealNote = () => {
  return useMutation({
    mutationFn: ({ deal, data }: useCreateDealNoteParams) => clientApi.post(`deals/${deal}/notes`, { ...data }),
  });
};
