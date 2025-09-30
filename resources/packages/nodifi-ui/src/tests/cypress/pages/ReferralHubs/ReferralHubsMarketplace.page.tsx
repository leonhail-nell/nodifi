import HubOutlined from '@mui/icons-material/HubOutlined';
import { Box, Stack, Typography } from '@mui/material';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralHubsMarketplaceList,
} from '../../../../components';
import { AssetFinanceExchangeLogo } from '../../../../constants';
import { useCurrentUser } from '../../../../hooks';

export const ReferralHubsMarketplace = () => {
  const { isMyCRM } = useCurrentUser();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'/system-management'} label={'Back'} hide={isMyCRM} />
        {isMyCRM ? (
          <Box component={'img'} width={150} src={AssetFinanceExchangeLogo} loading={'lazy'} />
        ) : (
          <PageTitleWithIcon title={'Marketplace'} icon={HubOutlined} />
        )}
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          {isMyCRM && (
            <>
              <Typography variant={'body2'}>
                Manage the referral hubs your group has access to, each referral hub specialises in different referral
                types.
              </Typography>

              <Typography color={'text.secondary'}>
                Sending referrals to these hubs are a great way to manage leads you do not have time for or do not do in
                house. When you refer one of your contacts to a hub you are retained as their marketing contact so these
                referral hubs can not send additional marketing to your client or refer them to other brokers.
              </Typography>
            </>
          )}

          <ReferralHubsMarketplaceList />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
