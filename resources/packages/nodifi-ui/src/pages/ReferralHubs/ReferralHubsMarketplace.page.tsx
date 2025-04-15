import HubOutlined from '@mui/icons-material/HubOutlined';
import { Box, Stack, Typography } from '@mui/material';
import { EnumsCrm } from '@nodifi/types';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleWithIcon,
  ReferralHubsMarketplaceList,
} from '../../components';
import { AssetFinanceExchangeLogo } from '../../constants';
import { useCurrentUser } from '../../hooks';

export const ReferralHubsMarketplace = () => {
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();

  const hideBackButton = useMemo(
    () => currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM || !currentUser?.user?.defaultGroup?.crm,
    [currentUser]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} hide={hideBackButton} />
        {currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM ? (
          <Box component={'img'} width={150} src={AssetFinanceExchangeLogo} loading={'lazy'} />
        ) : (
          <PageTitleWithIcon title={'Marketplace'} icon={HubOutlined} />
        )}
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          {currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM && (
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
