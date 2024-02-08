import { KeyContactTable, PageActions, PageContainer, PageHeader, PageTitle } from '@/components';

export const EnquiryIndex = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Enquiry" />
      </PageHeader>

      <KeyContactTable />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => undefined,
        }}
      />
    </PageContainer>
  );
};
