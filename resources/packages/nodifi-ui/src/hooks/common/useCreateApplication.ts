import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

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
