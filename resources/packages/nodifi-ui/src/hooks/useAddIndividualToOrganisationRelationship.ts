import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIndividualToOrganisationRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    individualId: string;
    throughOrganisationId?: string | null;
  };
};

export const useAddIndividualToOrganisationRelationship = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddIndividualToOrganisationRelationshipRequest>({
    mutationFn: ({ organisation, data }: UseAddIndividualToOrganisationRelationshipRequest) =>
      clientApi.post(`organisations/${organisation}/relationships/add-individual`, data),
  });
};
