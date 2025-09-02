import { paths } from '@/routes/paths';
import { Typography } from '@mui/material';
import {
  BankStatementsStepper,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  useBankStatementClientExperienceDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const ViewBankStatementRequest = () => {
  const { applicationId, hashId } = useParams();

  const { data: clientExperienceDetails, isSuccess } = useBankStatementClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hashId || !applicationId) {
    console.error('Missing hashId or applicationId when expected');
    return;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} label={'Application'} />
        <Typography variant={'h2'}>{'Bank Statement Request'}</Typography>
      </PageHeader>

      <PageContent>
        <BankStatementsStepper clientExperienceDetails={clientExperienceDetails} />
      </PageContent>
    </PageContainer>
  );
};

export default ViewBankStatementRequest;
