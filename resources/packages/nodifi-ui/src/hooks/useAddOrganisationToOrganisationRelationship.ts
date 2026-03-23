import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddOrganisationToOrganisationRelationshipRequest = {
  organisation: string;
  data: {
    relationshipType: string;
    kind: string;
    organisationId: string;
    keyIndividualIds?: string[];
  };
};

export const useAddOrganisationToOrganisationRelationship = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddOrganisationToOrganisationRelationshipRequest>(
    {
      mutationFn: ({ organisation, data }: UseAddOrganisationToOrganisationRelationshipRequest) =>
        clientApi.post(`organisations/${organisation}/relationships/add-organisation`, data),
    }
  );
};
