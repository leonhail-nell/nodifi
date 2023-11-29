import { GlassGuide } from '@/components';
import { Container } from '@mui/material';
import { ReactElement } from 'react';

export const GlassGuideFeature = (): ReactElement => {
  return (
    <Container maxWidth={'md'}>
      <GlassGuide />
    </Container>
  );
};
