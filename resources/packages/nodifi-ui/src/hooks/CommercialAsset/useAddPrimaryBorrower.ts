import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../schemas';

type AddBusinessParams = {
  application?: string;
};

type AddBusinessRequest = AddBusinessParams &
  (
    | {
        data: {
          selectExisting: true;
          businessId: string;
          partKindId?: string;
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

export const useAddPrimaryBorrower = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddBusinessRequest) =>
      clientApi.post(`applications/${application}/forms/commercial-asset/primary-borrower`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.enquiry.all(application || '') });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.roleTree.all(application || '') });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.calculators.availableScorecards(application || ''),
      });
    },
  });
};
