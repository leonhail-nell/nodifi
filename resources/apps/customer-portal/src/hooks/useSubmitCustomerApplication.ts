import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useSubmitCustomerApplication = () => {
  const queryClient = useQueryClient();

  return useMutation<App.Data.Applications.Customer.IndividualApplicationData, Error, string>({
    mutationFn: (application: string) => clientApi.post(`applications/${application}/customer/submit-application`),
    onSuccess: (_, application) => {
      queryClient.invalidateQueries({
        queryKey: ['application', application, 'customer', 'individual'],
      });
    },
  });
};
