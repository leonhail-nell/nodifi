import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { PrimaryIndividualFormSchemaType } from '../../../schemas';

type UseCreatePrimaryIndividualParams = PrimaryIndividualFormSchemaType & {
  application: string;
};

export const useCreatePrimaryIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['createPrimaryIndividual'],
    mutationFn: ({ application, ...data }: UseCreatePrimaryIndividualParams) =>
      clientApi.post<App.ApplicationForms.Enquiry.Data.Responses.PersonalDetailsData, PrimaryIndividualFormSchemaType>(
        `applications/${application}/forms/enquiry/individual/`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.all(application) });
    },
  });
};
