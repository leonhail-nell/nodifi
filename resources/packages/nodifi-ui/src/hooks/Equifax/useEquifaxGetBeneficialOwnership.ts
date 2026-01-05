import { clientApi } from '@nodifi/client-api';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { EquifaxBeneficialOwnershipFormSchemaType } from '../../schemas';

type BeneficialOwnershipResponse = App.Equifax.Data.EquifaxReportData & {
  formRequest: EquifaxBeneficialOwnershipFormSchemaType;
};

export const useEquifaxGetBeneficialOwnership = (id?: string) => {
  return useQuery<BeneficialOwnershipResponse>({
    queryKey: ['equifax', id, 'beneficial-owner'],
    queryFn: () => clientApi.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (query) => {
      const data = query.state.data;
      if (data && data.status !== EquifaxEnumsStatus.Complete && data.status !== EquifaxEnumsStatus.Failed) {
        return 20000;
      }
      return false;
    },
  });
};
