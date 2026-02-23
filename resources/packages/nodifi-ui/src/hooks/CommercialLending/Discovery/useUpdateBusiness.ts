import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';

type UseUpdateBusiness = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateBusiness = ({ onSuccess, onError }: UseUpdateBusiness = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      business,
      data,
    }: {
      application: string;
      business?: string;
      data?: Partial<CommercialEntitySchemaType> & { organisationId?: string | null };
    }) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.BusinessData, unknown>(
        `applications/${application}/forms/businesses/${business}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'businesses'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.bankStatements(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.documentCollection(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.businesses(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.details(application) });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
