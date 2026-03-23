import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UseChangePrimaryIndividualParams = {
  application: string;
  id: string;
};

export const useChangePrimaryIndividual = () => {
  return useMutation({
    mutationKey: ['changePrimaryIndividual'],
    mutationFn: ({ application, id }: UseChangePrimaryIndividualParams) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.PersonData, string>(
        `applications/${application}/forms/enquiry/individual/${id}/make-primary`
      ),
  });
};
