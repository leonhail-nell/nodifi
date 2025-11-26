import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateIndividualSchemaType } from '../schemas';

export const useCreateIndividual = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateIndividualSchemaType) =>
      clientApi.post<App.Crm.Individuals.Data.Responses.IndividualData, CreateIndividualSchemaType>(
        `individuals`,
        data
      ),
  });
};
