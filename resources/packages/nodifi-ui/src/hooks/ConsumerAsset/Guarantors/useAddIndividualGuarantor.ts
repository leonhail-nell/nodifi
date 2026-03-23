import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AddPersonSchemaType } from '../../../schemas';

type useAddIndividualGuarantorParams = {
  application?: string;
};

type useAddIndividualGuarantorRequest = useAddIndividualGuarantorParams &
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

export const useAddIndividualGuarantor = () => {
  return useMutation({
    mutationFn: ({ application, data }: useAddIndividualGuarantorRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/role-tree/guarantor/individual`,
        data
      ),
  });
};
