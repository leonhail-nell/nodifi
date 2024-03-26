import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const FeasibilityIndex = (): ReactElement => {
  const navigate = useNavigate();

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title={'Feasibility'} />
      </PageHeader>

      <PageContent>
        <Typography>Feasibility Page</Typography>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../scenarios', { relative: 'path' }),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../discovery', { relative: 'path' }),
        }}
      />
    </PageContainer>
  );
};
