import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateOrganisationNoteParams = {
  organisation: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateOrganisationNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisation, data }: useCreateOrganisationNoteParams) =>
      clientApi.post(`organisations/${organisation}/notes`, { ...data }),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'notes'] });
    },
  });
};
