import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { CommercialEntitySchemaType } from '../../../schemas';

type UseAddPrimaryEntityParams = CommercialEntitySchemaType & {
  application: string;
};

export const useAddPrimaryEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['addPrimaryEntity'],
    mutationFn: ({ application, ...data }: UseAddPrimaryEntityParams) =>
      client.post<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms'] });
    },
  });
};
