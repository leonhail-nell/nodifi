import { paths } from '@/routes/paths';
import {
  LenderSubmissionPageContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetCurrentDirectIntegration,
} from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const LenderSubmission = () => {
  const { application } = useParams();
  const { isLoading: isDirectIntegrationLoading } = useGetCurrentDirectIntegration(application);

  return (
    <PageContainer>
      <PageHeader mt={0}>
        <PageTitle title={'Lender Submission'} />
      </PageHeader>
      <PageContent flexGrow={1} isLoading={isDirectIntegrationLoading}>
        <LenderSubmissionPageContent integrationsPath={paths.systemManagement.integrations.href()} />
      </PageContent>
    </PageContainer>
  );
};

export default LenderSubmission;
