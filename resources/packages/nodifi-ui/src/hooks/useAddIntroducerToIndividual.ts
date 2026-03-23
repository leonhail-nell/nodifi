import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAddIntroducerToIndividualRequest = {
  individual: string;
  data: {
    organisationId: string;
  };
};

export const useAddIntroducerToIndividual = () => {
  return useMutation<
    App.Crm.Individuals.Data.Responses.IndividualIntroducerData,
    AxiosError<ValidationErrorResponse>,
    UseAddIntroducerToIndividualRequest
  >({
    mutationFn: ({ individual, data }: UseAddIntroducerToIndividualRequest) =>
      clientApi.post(`individuals/${individual}/introducers`, data),
  });
};
