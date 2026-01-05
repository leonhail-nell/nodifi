import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateApplicationSchemaType } from '../schemas';

export const useCreateApplication = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ ...data }: CreateApplicationSchemaType) =>
      clientApi.post<App.Data.Applications.ApplicationData, CreateApplicationSchemaType>(`applications`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['applications'] }),
  });
};
