import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateApplicationSchemaType } from '../schemas';

export const useCreateApplication = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateApplicationSchemaType) =>
      clientApi.post<App.Data.Applications.ApplicationData, CreateApplicationSchemaType>(`applications`, data),
  });
};
