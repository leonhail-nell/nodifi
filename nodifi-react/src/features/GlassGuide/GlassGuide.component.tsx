import { GlassGuide, PageContainer, PageTitle } from '@/components';
import { ReactElement } from 'react';

export const GlassGuideFeature = (): ReactElement => {
  return (
    <PageContainer halfWidth>
      <PageTitle title="Glass Guide" />

      <GlassGuide />
    </PageContainer>
  );
};
