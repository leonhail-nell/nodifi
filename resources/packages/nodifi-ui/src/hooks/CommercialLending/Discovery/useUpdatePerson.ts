import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditPersonDetailsSchemaType } from '../../../schemas';

interface IUseUpdatePerson {
  onSuccess?: () => void;
  onError?: () => void;
}

export const useUpdatePerson = ({ onSuccess, onError }: IUseUpdatePerson = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdatePerson'],
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: Partial<EditPersonDetailsSchemaType> & { individualId?: string | null };
    }) =>
      clientApi.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.details(application) });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.enablement.privacyPolicyRecipients(application),
      });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.bankStatements(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.individualDetails(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.clientPortal(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.enablement.documentCollection(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.people(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.expenses.living(application) });

      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });

      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.all(application),
      });

      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });

      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
