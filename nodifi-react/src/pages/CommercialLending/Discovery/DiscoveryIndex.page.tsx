import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const DiscoveryIndex = (): ReactElement => {
  const navigate = useNavigate();

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Discovery'} />
      </PageHeader>

      <PageContent>
        <Typography>Discovery Page</Typography>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../feasibility', { relative: 'path' }),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../enquiry', { relative: 'path' }),
        }}
      />
    </PageContainer>
  );
};
