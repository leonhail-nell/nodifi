import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumValuesLenderSubmissionStatus } from '@nodifi/types';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SubmitViaApiResultContent,
  useGetLenderSubmission,
} from '@nodifi/ui';
import { ReactElement, useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router';

const SubmitViaApiResult = (): ReactElement => {
  const { application, submission } = useParams();
  const [getLenderSubmissionEnabled, setGetLenderSubmissionEnabled] = useState(true);
  const { data: lenderSubmission, isLoading } = useGetLenderSubmission(
    application,
    submission,
    getLenderSubmissionEnabled
  );
  const navigate = useNavigate();

  const gotoApplicationSummary = useCallback(() => {
    navigate(paths.applications.application.apiSubmissions.href(application));
  }, [navigate, application]);

  useEffect(() => {
    const redirectTimer = setTimeout(() => {
      if (lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched) {
        gotoApplicationSummary();
      }
    }, 60000);

    return () => clearTimeout(redirectTimer);
  }, [gotoApplicationSummary, lenderSubmission?.status]);

  useEffect(() => {
    if (
      lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed ||
      lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
    ) {
      setGetLenderSubmissionEnabled(false);
    }
  }, [lenderSubmission?.status, setGetLenderSubmissionEnabled]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false} size={'xl'}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack label="Application Summary" buttonProps={{ onClick: gotoApplicationSummary }} />
          }
          title={'Submit to Lender via API'}
        />
      </PageHeader>
      <PageContent height={'100%'}>
        <SubmitViaApiResultContent lenderSubmission={lenderSubmission} />
      </PageContent>
    </PageContainer>
  );
};

export default SubmitViaApiResult;
