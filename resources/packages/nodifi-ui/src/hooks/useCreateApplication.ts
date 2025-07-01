import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type CreateApplicationRequest = {
  owner_user_id: string;
  group_id: string;
  template: string;
};

export const useCreateApplication = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateApplicationRequest) =>
      clientApi.post<App.Data.Applications.ApplicationData, CreateApplicationRequest>(
        `applications/credit-paper`,
        data
      ),
  });
};
