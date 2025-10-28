import { defaults } from '@/constants';
import Add from '@mui/icons-material/Add';
import { Stack } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  ReferralOverview,
  ReferralsTable,
  useGetReferralHubs,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

const DashboardPage = () => {
  const navigate = useNavigate();
  const { items: referralHubs } = useGetReferralHubs({ perPage: defaults.perPage });

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Referral',
        icon: Add,
        onClick: () => navigate(paths.newReferral.href()),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'AFX Referrals'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <Stack spacing={2}>
          <ReferralOverview referralHubs={referralHubs} />
          <ReferralsTable referralHubs={referralHubs} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default DashboardPage;
