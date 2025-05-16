import { PageLoader, useGetReferralHubs } from '@nodifi/ui';
import { useMemo } from 'react';
import { CreateReferralWizard, NoReferralPartners } from '../../pages';

export const CreateReferralLoader = () => {
  const { data, isFetching } = useGetReferralHubs({
    perPage: 6,
    hasAgreement: true,
  });
  const NoAvailableHubs = useMemo(() => (data?.pages?.at(0)?.data?.length ?? 0) === 0, [data]);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (NoAvailableHubs) {
    return <NoReferralPartners />;
  }

  return <CreateReferralWizard />;
};
