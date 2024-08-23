import { useHttpClientContext } from '@/providers';
import { CommercialEntitySchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddBusinessParams = {
  application?: string;
  node?: string;
};

type AddBusinessRequest = AddBusinessParams &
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
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, node, data }: AddBusinessRequest) =>
      client.post(`applications/${application}/forms/role-tree/${node}/add-business`, {
        ...data,
      }),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useRoleTree'] });
      queryClient.resetQueries({ queryKey: ['getNode'] });
      queryClient.resetQueries({ queryKey: ['useEntityStructureRoleTree'] });
    },
  });
};
