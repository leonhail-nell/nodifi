import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { EditOrganisationSchemaType } from '../schemas';
import { ValidationErrorResponse } from '../types';

type UseUpdateOrganisationRequest = {
  organisation?: string;
  data: EditOrganisationSchemaType;
};

export const useUpdateOrganisation = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseUpdateOrganisationRequest>({
    mutationFn: ({ organisation, data }: UseUpdateOrganisationRequest) =>
      clientApi.patch(`organisations/${organisation}`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation] });
    },
  });
};
