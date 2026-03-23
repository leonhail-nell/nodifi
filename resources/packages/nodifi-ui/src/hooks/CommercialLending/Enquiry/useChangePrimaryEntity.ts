import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UseChangePrimaryEntityParams = {
  application: string;
  id: string;
};

export const useChangePrimaryEntity = () => {
  return useMutation({
    mutationKey: ['changePrimaryEntity'],
    mutationFn: ({ application, id }: UseChangePrimaryEntityParams) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.BusinessData, string>(
        `applications/${application}/forms/enquiry/business/${id}/make-primary`
      ),
  });
};
