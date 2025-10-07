import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditPersonDetailsSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

type useUpdatePerson = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdatePerson = ({ onSuccess, onError }: useUpdatePerson = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: Partial<EditPersonDetailsSchemaType>;
    }) =>
      clientApi.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.details(application) });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.enablement.privacyPolicyRecipients(application),
      });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.bankStatements(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.individualDetails(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.documentCollection(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.enablement.clientPortal(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.roleTree.people(application) });

      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });

      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
