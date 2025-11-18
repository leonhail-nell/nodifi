import { NavigationBack } from '@/components/common/NavigationBack.component';
import { Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  BankStatementsStepper,
  PageContainer,
  PageContent,
  PageHeader,
  useBankStatementClientExperienceDetails,
  useNavigation,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const ViewBankStatementRequest = () => {
  const navigate = useNavigate();
  const { application, structure, hash } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        structure
          ? paths.applications.application.business.href(application || '')
          : paths.applications.application.individual.href(application || '')
      ),
    navigateLabel: 'Application',
  });

  const { data: clientExperienceDetails, isSuccess } = useBankStatementClientExperienceDetails(hash, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hash || !application) {
    console.error('Missing hashId or applicationId when expected');
    return;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <Typography variant={'h2'}>{'Bank Statement Request'}</Typography>
      </PageHeader>

      <PageContent>
        <BankStatementsStepper
          application={application}
          clientExperienceDetails={clientExperienceDetails}
          completeDescription={
            'Your statements have been retrieved successfully, you can continue with your application.'
          }
        />
      </PageContent>
    </PageContainer>
  );
};

export default ViewBankStatementRequest;
