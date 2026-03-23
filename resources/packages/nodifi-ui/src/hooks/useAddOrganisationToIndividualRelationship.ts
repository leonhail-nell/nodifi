import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddOrganisationToIndividualRelationshipRequest = {
  individual: string;
  data: {
    relationshipType: string;
    kind: string;
    organisationId: string;
    keyIndividualIds?: string[];
  };
};

export const useAddOrganisationToIndividualRelationship = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAddOrganisationToIndividualRelationshipRequest>({
    mutationFn: ({ individual, data }: UseAddOrganisationToIndividualRelationshipRequest) =>
      clientApi.post(`individuals/${individual}/relationships/add-organisation`, data),
  });
};
