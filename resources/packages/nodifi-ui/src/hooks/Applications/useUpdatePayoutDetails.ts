import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditLoanPayoutSchemaType } from '../../schemas';

type useUpdatePayoutDetailsRequest = {
  application?: string;
  data: EditLoanPayoutSchemaType;
};

export const useUpdatePayoutDetails = () => {
  return useMutation({
    mutationFn: ({ application, data }: useUpdatePayoutDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/payout-details`, data),
  });
};
