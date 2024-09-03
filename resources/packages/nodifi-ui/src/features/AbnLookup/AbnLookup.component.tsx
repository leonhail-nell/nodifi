import { AbnLookup, PageContainer, PageHeader, PageTitle } from '@/components';
import { ReactElement } from 'react';

export const AbnLookupFeature = (): ReactElement => {
  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="ABN Lookup" />
      </PageHeader>
      <AbnLookup />
    </PageContainer>
  );
};
