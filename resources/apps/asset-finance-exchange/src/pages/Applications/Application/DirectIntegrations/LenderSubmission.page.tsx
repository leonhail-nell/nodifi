import { Box, Divider } from '@mui/material';
import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const LenderSubmission = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title={'Lender Submission'} />
      </PageHeader>
      <PageContent>
        <Divider />
        <Box height={'1500px'}></Box>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Submit Application',
          onClick: () => {},
          buttonProps: {
            disabled: false,
          },
        }}
      />
    </PageContainer>
  );
};

export default LenderSubmission;
