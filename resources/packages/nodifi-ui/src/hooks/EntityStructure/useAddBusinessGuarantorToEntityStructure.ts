import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type AddBusinessGuarantorToEntityStructureRequest = {
  application: string;
  data:
    | {
        entityName: string;
        abn?: string;
        acn?: string;
        entityType: string;
        trustType?: string;
        purpose?: string;
      }
    | {
        organisationType?: string;
        entityId?: string;
        purpose?: string;
      };
};

export const useAddBusinessGuarantorToEntityStructure = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddBusinessGuarantorToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/add-business-guarantor`,
        data
      ),
  });
};
