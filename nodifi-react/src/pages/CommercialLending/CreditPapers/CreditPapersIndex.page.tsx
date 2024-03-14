import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const CreditPapersIndex = (): ReactElement => {
  const navigate = useNavigate();

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title={'Credit Papers'} />
      </PageHeader>

      <PageContent>
        <Typography>Credit Papers Page</Typography>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Finish',
          onClick: () => undefined,
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../scenarios', { relative: 'path' }),
        }}
      />
    </PageContainer>
  );
};
