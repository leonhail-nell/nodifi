import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type AddBusinessApplicantToEntityStructureRequest = {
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

export const useAddBusinessApplicantToEntityStructure = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddBusinessApplicantToEntityStructureRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/entity-structure/add-business-applicant`,
        data
      ),
  });
};
