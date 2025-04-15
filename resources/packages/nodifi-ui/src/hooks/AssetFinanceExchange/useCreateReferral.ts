import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import {
  CreateReferralFormSchemaType,
  CreateReferralFormSummarySchemaType,
  CreateReferringPartnerFormSchemaType,
} from '../../schemas';

export const useCreateReferral = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (
      data: CreateReferralFormSchemaType & (CreateReferralFormSummarySchemaType | CreateReferringPartnerFormSchemaType)
    ) => client.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(`/partner-portal/referrals/`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['partner-portal'] });
    },
  });
};
