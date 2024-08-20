import { useHttpClientContext } from '@/providers';
import { getFlatFees, getPercentageFees } from '@/utils';
import { useQuery } from '@tanstack/react-query';

const transformReferralHubData = (
  data: App.ReferralHubs.Data.ReferralHubData & { fees: App.ReferralHubs.Data.ReferralFees.ReferralFeeData[] }
): App.ReferralHubs.Data.ReferralHubData => {
  return {
    ...data,
    ...{
      fees: data.fees.map((fee) => ({
        ...fee,
        flatFee: getFlatFees({ fees: fee.fees }),
        percentageFee: getPercentageFees({ fees: fee.fees }),
      })),
    },
  };
};

export const useGetOwnedReferralHub = (options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetOwnedReferralHub'],
    queryFn: (): Promise<App.ReferralHubs.Data.ReferralHubData> => client.get('referral-hubs/owned'),
    ...options,
    select: transformReferralHubData,
  });
};
