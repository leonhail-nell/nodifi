import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type AddBusinessToEntityStructureRequest = {
  application: string;
  partId: string;
  data:
    | {
        entityName: string;
        abn?: string;
        acn?: string;
        entityType: string;
        trustType?: string;
        partKindId: string;
      }
    | {
        organisationType?: string;
        entityId?: string;
        partKindId: string;
      };
};

export const useAddBusinessToEntityStructure = () => {
  return useMutation({
    mutationFn: ({ application, partId, data }: AddBusinessToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/${partId}/add-business`,
        data
      ),
  });
};
