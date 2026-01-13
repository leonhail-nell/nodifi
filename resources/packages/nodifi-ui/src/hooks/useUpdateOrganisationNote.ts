import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateOrganisationNoteRequest = {
  organisation: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateOrganisationNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisation, note, data }: useUpdateOrganisationNoteRequest) =>
      clientApi.patch(`organisations/${organisation}/notes/${note}`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'notes'] });
    },
  });
};
