import { Box, Divider } from '@mui/material';
import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const LenderSpecificData = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title={'Lender Specific Data'} />
      </PageHeader>
      <PageContent>
        <Divider />
        <Box height={'1500px'}></Box>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save Changes',
          onClick: () => {},
          buttonProps: {
            disabled: false,
            variant: 'light',
          },
        }}
      />
    </PageContainer>
  );
};

export default LenderSpecificData;
