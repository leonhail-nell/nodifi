import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';

type AddGuarantorParams = {
  application?: string;
};

type AddGuarantorRequest = AddGuarantorParams &
  (
    | {
        data: {
          selectExisting: true;
          businessId: string;
          partKindId?: string;
          purpose?: string;
          kindId: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
          kindId: string;
        } & CommercialEntitySchemaType;
      }
  );

export const useAddGuarantor = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddGuarantorRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/role-tree/guarantor/business`,
        {
          ...data,
        }
      ),
    onSuccess: (_, { application }) =>
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.guarantors.all(application ?? ''),
      }),
  });
};
