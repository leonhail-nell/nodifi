import { useHttpClientContext } from '@/providers';
import { AddPersonSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddPersonParams = {
  application?: string;
  node?: string;
};

type AddPersonRequest = AddPersonParams &
  (
    | {
        data: {
          selectExisting: true;
          personId: string;
          partKindId?: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
        } & AddPersonSchemaType;
      }
  );

export const useAddPerson = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, node, data }: AddPersonRequest) =>
      client.post(`applications/${application}/forms/role-tree/${node}/add-person`, {
        ...data,
      }),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useRoleTree'] });
      queryClient.resetQueries({ queryKey: ['useEnquiryPeople'] });
      queryClient.resetQueries({ queryKey: ['getNode'] });
      queryClient.resetQueries({ queryKey: ['useEntityStructureRoleTree'] });
      queryClient.resetQueries({ queryKey: ['useExistingPeople'] });
    },
  });
};
