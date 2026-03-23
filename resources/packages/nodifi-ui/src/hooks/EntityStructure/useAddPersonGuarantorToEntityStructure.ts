import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type AddPersonGuarantorToEntityStructureRequest = {
  application: string;
  data:
    | {
        firstName: string;
        lastName: string;
        phone?: string;
        email?: string;
        purpose: string;
      }
    | {
        applicableEntityType?: string;
        entityId?: string;
        purpose: string;
      };
};

export const useAddPersonGuarantorToEntityStructure = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddPersonGuarantorToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/add-person-guarantor`,
        data
      ),
  });
};
