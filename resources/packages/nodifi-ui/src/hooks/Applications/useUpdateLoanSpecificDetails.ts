import { clientApi } from '@nodifi/client-api';
import { toIsoDate } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';

type useUpdateLoanSpecificDetailsRequest = {
  application?: string;
  data: EditLoanSpecificDetailsSchemaType;
};

export const useUpdateLoanSpecificDetails = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdateLoanSpecificDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/loan-details`, {
        ...data,
        settlementDate: toIsoDate(data?.settlementDate ?? null),
        estimatedSettlement: toIsoDate(data?.estimatedSettlement ?? null),
        maturityDate: toIsoDate(data?.maturityDate ?? null),
        structuredPayments: data.structuredPayments.map((o) => ({
          period: o.period,
          date: toIsoDate(o.date),
          paymentAmount: o.paymentAmount,
          plusRegularPayment: o.plusRegularPayment,
        })),
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['calculators', application] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
    },
  });
};
