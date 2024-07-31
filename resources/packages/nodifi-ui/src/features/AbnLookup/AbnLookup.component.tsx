import { AbnLookup, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { ReactElement } from 'react';

export const AbnLookupFeature = (): ReactElement => {
  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="ABN Lookup" />
      </PageHeader>
      <PageContent>
        <AbnLookup />
      </PageContent>
    </PageContainer>
  );
};
