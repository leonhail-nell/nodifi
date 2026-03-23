import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrganizationSchemaType } from '../schemas';

export const useCreateOrganisation = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateOrganizationSchemaType) =>
      clientApi.post<App.Crm.Organisations.Data.Responses.OrganisationData, CreateOrganizationSchemaType>(
        `organisations`,
        data
      ),
  });
};
