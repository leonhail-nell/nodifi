import { GlassGuide, PageTitle } from '@/components';
import { Container } from '@mui/material';
import { ReactElement } from 'react';

export const GlassGuideFeature = (): ReactElement => {
  return (
    <Container maxWidth={'md'}>
      <PageTitle title="Glass Guide" />

      <GlassGuide />
    </Container>
  );
};
