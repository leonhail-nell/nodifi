import HubOutlined from '@mui/icons-material/HubOutlined';
import { Stack } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitleWithIcon, ReferralHubsMarketplaceList } from '@nodifi/ui';

export const MarketplacePage = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageHeader>
        <PageTitleWithIcon title={'Marketplace'} icon={HubOutlined} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <ReferralHubsMarketplaceList />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
export default MarketplacePage;
