import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIntroducerToIndividualRequest = {
  individual: string;
  data: {
    organisationId: string;
  };
};

export const useAddIntroducerToIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation<
    App.Crm.Individuals.Data.Responses.IndividualIntroducerData,
    AxiosError<ValidationErrorResponse>,
    UseAddIntroducerToIndividualRequest
  >({
    mutationFn: ({ individual, data }: UseAddIntroducerToIndividualRequest) =>
      clientApi.post(`individuals/${individual}/introducers`, data),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', 'introducer-users'] });
      queryClient.invalidateQueries({ queryKey: ['individuals', individual] });
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'introducers'] });
    },
  });
};
