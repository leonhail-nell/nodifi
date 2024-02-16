import { KeyContactTable, PageActions, PageContainer, PageHeader, PageTitle } from '@/components';
import { useKeyContact } from '@/hooks';
import { useParams } from 'react-router-dom';

export const EnquiryIndex = () => {
  const { application } = useParams();
  const {
    data: keyContacts,
    isLoading: isKeyContactsLoading,
    isSuccess: isKeyContactsSuccess,
    isError: isKeyContactsError,
  } = useKeyContact(application);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Enquiry" />
      </PageHeader>

      <KeyContactTable
        keyContacts={keyContacts ?? []}
        isKeyContactsLoading={isKeyContactsLoading}
        isKeyContactsError={isKeyContactsError}
        isKeyContactsSuccess={isKeyContactsSuccess}
      />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => undefined,
        }}
      />
    </PageContainer>
  );
};
