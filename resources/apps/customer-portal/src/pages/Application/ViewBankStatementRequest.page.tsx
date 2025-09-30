import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { Typography } from '@mui/material';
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
  const { application, hash } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.href(application || '')),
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
        <BankStatementsStepper clientExperienceDetails={clientExperienceDetails} />
      </PageContent>
    </PageContainer>
  );
};

export default ViewBankStatementRequest;
