import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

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
      }
    | {
        applicableEntityType?: string;
        entityId?: string;
        partKindId: string;
      };
};

export const useAddPersonToEntityStructure = () => {
  return useMutation({
    mutationFn: ({ application, partId, data }: AddPersonToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/${partId}/add-person`,
        data
      ),
  });
};
