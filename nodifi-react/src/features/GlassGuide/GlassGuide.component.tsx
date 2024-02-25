import { GlassGuide, PageContainer, PageHeader, PageTitle } from '@/components';
import { ReactElement } from 'react';

export const GlassGuideFeature = (): ReactElement => {
  return (
    <PageContainer size="md">
      <PageHeader>
        <PageTitle title="Glass's Guide" />
      </PageHeader>

      <GlassGuide />
    </PageContainer>
  );
};
