import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  LenderSubmissionPageContent,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetCurrentDirectIntegration,
  useValidatedParams,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const LenderSubmission = () => {
  const { application } = useValidatedParams('application');

  const { data, isLoading: isDirectIntegrationLoading } = useGetCurrentDirectIntegration(application);

  const navigate = useNavigate();

  return (
    <PageContainer>
      <PageHeader mt={0}>
        <PageTitle title={'Lender Submission'} />
      </PageHeader>

      <PageContent flexGrow={1} isLoading={isDirectIntegrationLoading}>
        <LenderSubmissionPageContent integrationsPath={paths.systemManagement.integrations.href()} />
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Back',
          onClick: () =>
            navigate(
              data?.hasLenderSpecifics
                ? paths.applications.application.directIntegrations.lenderSpecificData.href(application)
                : paths.applications.application.directIntegrations.validation.href(application)
            ),
        }}
      />
    </PageContainer>
  );
};

export default LenderSubmission;
