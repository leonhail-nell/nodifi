import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';

type UseAddPrimaryEntityParams = CommercialEntitySchemaType & {
  application: string;
};

export const useAddPrimaryEntity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['addPrimaryEntity'],
    mutationFn: ({ application, ...data }: UseAddPrimaryEntityParams) =>
      clientApi.post<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms'] });
    },
  });
};
