import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateOrganisationNoteParams = {
  organisation: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateOrganisationNote = () => {
  return useMutation({
    mutationFn: ({ organisation, data }: useCreateOrganisationNoteParams) =>
      clientApi.post(`organisations/${organisation}/notes`, { ...data }),
  });
};
