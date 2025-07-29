import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type CreateCreditPaperApplicationRequest = {
  owner_user_id: string;
  group_id: string;
  template: string;
};

export const useCreateCreditPaperApplication = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateCreditPaperApplicationRequest) =>
      clientApi.post<App.Data.Applications.ApplicationData, CreateCreditPaperApplicationRequest>(
        `applications/credit-paper`,
        data
      ),
  });
};
