import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  LenderSubmissionPageContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetCurrentDirectIntegration,
  useValidatedParams,
} from '@nodifi/ui';

const LenderSubmission = () => {
  const { application } = useValidatedParams('application');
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
