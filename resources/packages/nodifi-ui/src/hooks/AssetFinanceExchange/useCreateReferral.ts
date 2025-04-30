import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import {
  CreateReferralFormSchemaType,
  CreateReferralFormSummarySchemaType,
  CreateReferringPartnerFormSchemaType,
} from '../../schemas';

export const useCreateReferral = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (
      data: CreateReferralFormSchemaType & (CreateReferralFormSummarySchemaType | CreateReferringPartnerFormSchemaType)
    ) => clientApi.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(`/partner-portal/referrals/`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['partner-portal'] });
    },
  });
};
