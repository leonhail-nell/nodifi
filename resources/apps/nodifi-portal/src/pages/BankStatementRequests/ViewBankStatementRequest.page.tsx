import { Typography } from '@mui/material';
import {
  BankStatementsStepper,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleMeta,
  useBankStatementClientExperienceDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const ViewBankStatementRequest = () => {
  const { hashId } = useParams();

  const { data: clientExperienceDetails, isSuccess } = useBankStatementClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hashId) {
    return;
  }

  return (
    <PageContainer size={'sm'} disableGutters={false} sx={{ flexGrow: 1 }}>
      <PageHeader>
        <PageTitleMeta showAppName={false}>
          <title>{`Bank Statements Request | ${clientExperienceDetails.groupName}`}</title>
        </PageTitleMeta>
        <Typography variant="h2">{'Bank Statements Request'}</Typography>
      </PageHeader>

      <PageContent>
        <BankStatementsStepper clientExperienceDetails={clientExperienceDetails} />
      </PageContent>
    </PageContainer>
  );
};

export default ViewBankStatementRequest;
