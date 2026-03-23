import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditOrganisationSchemaType } from '../schemas';

type UseUpdateOrganisationRequest = {
  organisation?: string;
  data: EditOrganisationSchemaType;
};

export const useUpdateOrganisation = () => {
  return useMutation({
    mutationFn: ({ organisation, data }: UseUpdateOrganisationRequest) =>
      clientApi.patch<App.Crm.Organisations.Data.Responses.OrganisationData, EditOrganisationSchemaType>(
        `organisations/${organisation}`,
        data
      ),
  });
};
