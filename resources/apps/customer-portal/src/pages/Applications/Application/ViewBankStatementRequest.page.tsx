import { NavigationBack } from '@/components/common/NavigationBack.component';
import { Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  BankStatementsStepper,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBankStatementClientExperienceDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router';

const ViewBankStatementRequest = () => {
  const { application, structure, hash } = useParams();

  const { data: clientExperienceDetails, isSuccess } = useBankStatementClientExperienceDetails(hash, {
    throwOnError: true,
  });

  if (!isSuccess || !hash || !application) {
    console.error('Missing hashId or applicationId when expected');
    return;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <Typography variant={'h2'}>{'Bank Statement Request'}</Typography>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={'Applications'}
              to={
                structure
                  ? paths.applications.application.business.href(application || '')
                  : paths.applications.application.individual.href(application || '')
              }
            />
          }
          title={'Bank Statement Request'}
        />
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
