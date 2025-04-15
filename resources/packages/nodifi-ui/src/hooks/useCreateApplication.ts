import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

type CreateApplicationRequest = {
  owner_user_id: string;
  group_id: string;
  template: string;
};

export const useCreateApplication = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ ...data }: CreateApplicationRequest) =>
      client.post<App.Data.Applications.ApplicationData, CreateApplicationRequest>(`applications`, data),
  });
};
