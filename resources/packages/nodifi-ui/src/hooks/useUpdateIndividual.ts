import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditIndividualSchemaType } from '../schemas';

type useUpdateIndividualRequest = {
  individual?: string;
  data: EditIndividualSchemaType;
};

export const useUpdateIndividual = () => {
  return useMutation({
    mutationFn: ({ individual, data }: useUpdateIndividualRequest) =>
      clientApi.patch<App.Crm.Individuals.Data.Responses.IndividualData, EditIndividualSchemaType>(
        `individuals/${individual}`,
        data
      ),
  });
};
