import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { CommercialEntitySchemaType } from '../../../schemas';

type UseUpdateBusiness = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateBusiness = ({ onSuccess, onError }: UseUpdateBusiness = {}) => {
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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'businesses'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
