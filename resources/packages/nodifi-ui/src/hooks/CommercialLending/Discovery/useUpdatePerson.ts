import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditPersonDetailsSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

type useUpdatePerson = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdatePerson = ({ onSuccess, onError }: useUpdatePerson = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: EditPersonDetailsSchemaType;
    }) =>
      client.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.details(application) });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'privacy-policy-recipients'],
      });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
