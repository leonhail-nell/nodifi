import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateOrganisationNoteRequest = {
  organisation: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateOrganisationNote = () => {
  return useMutation({
    mutationFn: ({ organisation, note, data }: useUpdateOrganisationNoteRequest) =>
      clientApi.patch(`organisations/${organisation}/notes/${note}`, data),
  });
};
