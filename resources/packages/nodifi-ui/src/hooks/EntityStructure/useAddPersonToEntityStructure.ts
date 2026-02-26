import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddPersonToEntityStructureRequest = {
  application: string;
  partId: string;
  data:
    | {
        firstName: string;
        lastName: string;
        phone?: string;
        email?: string;
        partKindId: string;
        duplicateChecked: boolean;
      }
    | {
        applicableEntityType?: string;
        entityId?: string;
        partKindId: string;
      };
};

export const useAddPersonToEntityStructure = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, partId, data }: AddPersonToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/${partId}/add-person`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
