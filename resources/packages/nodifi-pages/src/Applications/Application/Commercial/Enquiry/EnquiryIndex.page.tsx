import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EditEnquiryForm, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const EnquiryIndex = () => {
  const { application } = useParams();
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
          onClick: () => navigate(paths.applications.application.commercial.discovery.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default EnquiryIndex;
