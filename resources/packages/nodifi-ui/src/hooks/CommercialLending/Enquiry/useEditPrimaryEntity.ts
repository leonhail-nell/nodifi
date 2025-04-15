import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { CommercialEntitySchemaType } from '../../../schemas';

interface EditBusinessParams {
  application?: string;
  business?: string;
  data: {
    kindId: string;
  } & CommercialEntitySchemaType;
}

export const useEditPrimaryEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updatePrimaryEntity'],
    mutationFn: ({ application, business, data }: EditBusinessParams) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/${business}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
    },
  });
};
