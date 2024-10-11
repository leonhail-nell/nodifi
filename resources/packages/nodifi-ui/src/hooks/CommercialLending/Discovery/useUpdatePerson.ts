import { useHttpClientContext } from '@/providers';
import { EditPersonDetailsSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
      application?: string;
      person?: string;
      data?: EditPersonDetailsSchemaType;
    }) =>
      client.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['useRoleTree'] });
      queryClient.invalidateQueries({ queryKey: ['usePeople'] });
      queryClient.resetQueries({ queryKey: ['useEntityStructureRoleTree'] });
      queryClient.resetQueries({ queryKey: ['usePerson'] });
      queryClient.invalidateQueries({ queryKey: ['useApplicationApplicants', data.applicationGuid] });
      queryClient.invalidateQueries({ queryKey: ['useApplicants', data.applicationGuid] });
      queryClient.resetQueries({ queryKey: ['useGetPrivacyAndCreditGuideRecipients', data.applicationGuid] });
      queryClient.resetQueries({ queryKey: ['useIndividualDetails', data.applicationGuid] });
      queryClient.resetQueries({ queryKey: ['useApplicationDetails', data.applicationGuid] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
