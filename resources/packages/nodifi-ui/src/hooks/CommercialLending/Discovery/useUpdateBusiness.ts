import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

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
      data?: CommercialEntitySchemaType;
    }) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.BusinessData, unknown>(
        `applications/${application}/forms/businesses/${business}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'businesses'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.bankStatements(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.documentCollection(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.roleTree.businesses(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.details(application) });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
