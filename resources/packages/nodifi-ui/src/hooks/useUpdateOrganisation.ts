import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditOrganisationSchemaType } from '../schemas';

type UseUpdateOrganisationRequest = {
  organisation?: string;
  data: EditOrganisationSchemaType;
};

export const useUpdateOrganisation = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisation, data }: UseUpdateOrganisationRequest) =>
      clientApi.patch<App.Crm.Organisations.Data.Responses.OrganisationData, EditOrganisationSchemaType>(
        `organisations/${organisation}`,
        data
      ),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', 'introducer-groups'] });
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation] });
    },
  });
};
