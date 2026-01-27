import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrganizationSchemaType } from '../schemas';

export const useCreateOrganisation = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ ...data }: CreateOrganizationSchemaType) =>
      clientApi.post<App.Crm.Organisations.Data.Responses.OrganisationData, CreateOrganizationSchemaType>(
        `organisations`,
        data
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['organisations'] });
    },
  });
};
