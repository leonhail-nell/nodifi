import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateDealNoteParams = {
  deal: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateDealNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ deal, data }: useCreateDealNoteParams) => clientApi.post(`deals/${deal}/notes`, { ...data }),
    onSuccess: (_, { deal }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', deal, 'notes'] });
    },
  });
};
