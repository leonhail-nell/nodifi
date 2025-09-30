import { EnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import { useMemo } from 'react';
import { PageLoader } from '../../../../components';
import { useGetReferralHubs } from '../../../../hooks';
import { CreateCoPilot } from '../../pages/AssetFinanceExchange/CreateCoPilot.page';
import { NoReferralPartners } from '../../pages/AssetFinanceExchange/NoReferralPartners.page';

export const CreateCoPilotLoader = () => {
  const { data, isFetching } = useGetReferralHubs({
    perPage: 6,
    hasAgreement: true,
    loanType: EnumsReferralHubsReferralHubLoanType.CommercialAssetCopilot,
  });
  const NoAvailableHubs = useMemo(() => (data?.pages?.at(0)?.data?.length ?? 0) === 0, [data]);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (NoAvailableHubs) {
    return (
      <NoReferralPartners
        description={
          'There are no partners with an active agreement who support co-pilot applications, please view the marketplace and create an agreement with hub who does support this loan type.'
        }
      />
    );
  }

  return <CreateCoPilot />;
};
