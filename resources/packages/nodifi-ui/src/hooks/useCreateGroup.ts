import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateGroupSchemaType } from '../schemas';

export const useCreateGroup = () => {
  return useMutation({
    mutationFn: ({ ...data }: CreateGroupSchemaType) =>
      clientApi.post<App.Crm.Collections.Data.Responses.CollectionRowData, CreateGroupSchemaType>(`groups`, data),
  });
};
