import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const ScenariosIndex = (): ReactElement => {
  const navigate = useNavigate();

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title={'Scenarios'} />
      </PageHeader>

      <PageContent>
        <Typography>Scenarios Page</Typography>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../credit-papers', { relative: 'path' }),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../feasibility', { relative: 'path' }),
        }}
      />
    </PageContainer>
  );
};
