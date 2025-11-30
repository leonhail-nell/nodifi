import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { PrimaryIndividualFormSchemaType } from '../../../schemas';

type UseUpdatePrimaryIndividualParams = PrimaryIndividualFormSchemaType & {
  application: string;
  individualId: string;
};

export const useUpdatePrimaryIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updatePrimaryIndividual'],
    mutationFn: ({ application, individualId, ...data }: UseUpdatePrimaryIndividualParams) =>
      clientApi.patch<App.ApplicationForms.Enquiry.Data.Responses.PersonalDetailsData, PrimaryIndividualFormSchemaType>(
        `applications/${application}/forms/enquiry/individual/${individualId}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.all(application) });
    },
  });
};
