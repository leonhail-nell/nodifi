import { defaults } from '@/constants';
import Add from '@mui/icons-material/Add';
import { Stack } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  ActionButtons,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  ReferralOverview,
  ReferralsTable,
  useGetReferralHubs,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const DashboardPage = () => {
  const navigate = useNavigate();
  const { items: referralHubs } = useGetReferralHubs({ perPage: defaults.perPage });

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Referral',
        startIcon: Add,
        onClick: () => navigate(paths.newReferral.href()),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'AFX Referrals'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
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
