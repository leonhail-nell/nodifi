import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type AddBusinessGuarantorToEntityStructureRequest = {
  application: string;
  data:
    | {
        entityName: string;
        abn?: string;
        acn?: string;
        entityType: string;
        purpose?: string;
        duplicateChecked: boolean;
      }
    | {
        organisationType?: string;
        entityId?: string;
        purpose?: string;
      };
};

export const useAddBusinessGuarantorToEntityStructure = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddBusinessGuarantorToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/add-business-guarantor`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
