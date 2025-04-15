import { EquifaxEnumsStatus } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxBeneficialOwnershipFormSchemaType } from '../../schemas';

type BeneficialOwnershipResponse = App.Equifax.Data.EquifaxReportData & {
  formRequest: EquifaxBeneficialOwnershipFormSchemaType;
};

export const useEquifaxGetBeneficialOwnership = (id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<BeneficialOwnershipResponse>({
    queryKey: ['equifax', id, 'beneficial-owner'],
    queryFn: () => client.get(`equifax/${id}`),
    enabled: !!id,
    refetchInterval: (data) => {
      if (data && data.status !== EquifaxEnumsStatus.Complete && data.status !== EquifaxEnumsStatus.Failed) {
        return 20000;
      }
      return false;
    },
  });
};
