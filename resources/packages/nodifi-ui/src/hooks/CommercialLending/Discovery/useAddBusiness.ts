import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';

type AddBusinessParams = {
  application?: string;
  node?: string;
};

export type AddBusinessRequest = AddBusinessParams &
  (
    | {
        data: {
          selectExisting: true;
          businessId: string;
          partKindId?: string;
          kindId: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
          kindId: string;
        } & CommercialEntitySchemaType;
      }
  );

export const useAddBusiness = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, node, data }: AddBusinessRequest) =>
      clientApi.post(`applications/${application}/forms/role-tree/${node}/add-business`, {
        ...data,
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
