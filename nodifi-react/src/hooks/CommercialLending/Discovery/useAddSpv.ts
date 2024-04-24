import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddSpvParams = {
  application?: string;
};

type AddSpvRequest = AddSpvParams &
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

export const useAddSpv = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddSpvRequest) =>
      client.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/role-tree/spv`,
        {
          ...data,
        }
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useRoleTree'] }),
  });
};
