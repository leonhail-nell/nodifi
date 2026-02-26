import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddPersonSpvToEntityStructureRequest = {
  application: string;
  data:
    | {
        firstName: string;
        lastName: string;
        phone?: string;
        email?: string;
        purpose: string;
        duplicateChecked: boolean;
      }
    | {
        applicableEntityType?: string;
        entityId?: string;
        purpose: string;
      };
};

export const useAddPersonSpvToEntityStructure = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPersonSpvToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/add-person-spv`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
