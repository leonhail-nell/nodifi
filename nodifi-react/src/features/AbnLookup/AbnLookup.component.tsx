import { AbnLookup, PageContainer, PageHeader, PageTitle } from '@/components';
import { ReactElement } from 'react';

export const AbnLookupFeature = (): ReactElement => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="ABN Lookup" />
      </PageHeader>
      <AbnLookup />
    </PageContainer>
  );
};
