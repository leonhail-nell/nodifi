import LoopIcon from '@mui/icons-material/Loop';
import { Box, Divider } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Validation = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle
          title={'Validation'}
          actions={[
            {
              label: 'Re-Check Data',
              onClick: () => {},
              icon: LoopIcon,
            },
          ]}
        />
      </PageHeader>
      <PageContent>
        <Divider />
        <Box height={'1500px'}></Box>
      </PageContent>
    </PageContainer>
  );
};

export default Validation;
