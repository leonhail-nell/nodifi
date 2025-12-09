import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { IndividualBusinessDetailsSchemaType } from '../../../schemas';

export const useUpdateBusinessDetails = ({ onSuccess, onError }: { onSuccess?: () => void; onError?: () => void }) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: IndividualBusinessDetailsSchemaType;
    }) => {
      return clientApi.patch<App.ApplicationForms.People.Data.Responses.BusinessDetailsData, unknown>(
        `applications/${application}/forms/people/${person}/business-details`,
        data
      );
    },
    onSuccess: (_, { application, person }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.businessDetails(application, person),
      });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.show(application, person) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.details(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.people(application) });

      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
