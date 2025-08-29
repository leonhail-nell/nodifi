import { EditEnquiryForm, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const EnquiryIndex = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Enquiry'} />
      </PageHeader>

      <PageContent spacing={2}>
        <EditEnquiryForm />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../discovery'),
        }}
      />
    </PageContainer>
  );
};

export default EnquiryIndex;
