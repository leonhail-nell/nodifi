import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateIndividualSchemaType } from '../schemas';

export const useCreateIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ ...data }: CreateIndividualSchemaType) =>
      clientApi.post<App.Crm.Individuals.Data.Responses.IndividualData, CreateIndividualSchemaType>(
        `individuals`,
        data
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
    },
  });
};
