import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AddPersonSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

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
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useAddIndividualGuarantorRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/role-tree/guarantor/individual`,
        data
      ),
    onSuccess: (_, { application }) =>
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.roleTree.guarantors.all(application ?? ''),
      }),
  });
};
