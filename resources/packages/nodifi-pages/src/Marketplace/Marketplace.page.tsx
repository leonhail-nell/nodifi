import HubOutlined from '@mui/icons-material/HubOutlined';
import { Box, Stack, Typography } from '@mui/material';
import { CrmLoaderData } from '@nodifi/loaders';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { systemManagement } from '@nodifi/paths/shared/systemManagement.paths';
import {
  AssetFinanceExchangeLogo,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferralHubsMarketplaceList,
  usePlatformContext,
  useRouteLoaderData,
} from '@nodifi/ui';

const Marketplace = () => {
  const { isAfx } = usePlatformContext();
  const { isMyCRM } = useRouteLoaderData<CrmLoaderData>(paths.marketplace.path);

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: isAfx ? '3vh' : '' }}>
      <PageHeader>
        {isMyCRM ? (
          <Box component={'img'} width={150} src={AssetFinanceExchangeLogo} loading={'lazy'} />
        ) : (
          <PageTitle
            startAdornment={
              <NavigationBack to={systemManagement.systemManagement.href()} label={'Back'} hide={isMyCRM || isAfx} />
            }
            title={'Marketplace'}
            icon={HubOutlined}
          />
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

export default Marketplace;
