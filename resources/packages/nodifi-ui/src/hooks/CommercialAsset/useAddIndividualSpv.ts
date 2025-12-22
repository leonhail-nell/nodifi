import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AddPersonSchemaType } from '../../schemas';

type AddIndividualSpvParams = {
  application?: string;
};

type AddIndividualSpvRequest = AddIndividualSpvParams &
  (
    | {
        data: {
          selectExisting: true;
          personId: string;
          partKindId?: string;
          personalDetails?: {
            isSoleTrader?: boolean;
          };
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
        } & AddPersonSchemaType;
      }
  );

export const useAddIndividualSpv = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddIndividualSpvRequest) =>
      clientApi.post<App.ApplicationForms.RoleTree.Data.Responses.NodeData, unknown>(
        `applications/${application}/forms/role-tree/individual-spv`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.enquiry.all(application || '') });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.all(application || '') });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application || '') });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.calculators.availableScorecards(application || ''),
      });
    },
  });
};
