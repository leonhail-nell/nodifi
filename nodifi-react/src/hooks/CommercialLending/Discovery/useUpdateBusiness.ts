import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useUpdateBusiness = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      business,
      data,
    }: {
      application?: string;
      business?: string;
      data?: CommercialEntitySchemaType;
    }) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, unknown>(
        `applications/${application}/forms/businesses/${business}`,
        data
      ),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['getBusiness', data.id] });
      queryClient.invalidateQueries({ queryKey: ['useRoleTree'] });
    },
  });
};
