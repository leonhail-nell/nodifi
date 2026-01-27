import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditIndividualSchemaType } from '../schemas';

type useUpdateIndividualRequest = {
  individual?: string;
  data: EditIndividualSchemaType;
};

export const useUpdateIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individual, data }: useUpdateIndividualRequest) =>
      clientApi.patch<App.Crm.Individuals.Data.Responses.IndividualData, EditIndividualSchemaType>(
        `individuals/${individual}`,
        data
      ),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual] });
    },
  });
};
