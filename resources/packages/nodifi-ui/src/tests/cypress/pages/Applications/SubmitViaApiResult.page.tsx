import { NodifiEnumValuesLenderSubmissionStatus } from '@nodifi/types';
import { ReactElement, useCallback, useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SubmitViaApiResultContent,
} from '../../../../components';
import { useGetLenderSubmission } from '../../../../hooks';

export const SubmitViaApiResult = (): ReactElement => {
  const { application, submission } = useParams();
  const [getLenderSubmissionEnabled, setGetLenderSubmissionEnabled] = useState(true);
  const { data: lenderSubmission, isLoading } = useGetLenderSubmission(
    application,
    submission,
    getLenderSubmissionEnabled
  );
  const navigate = useNavigate();

  const gotoApplicationSummary = useCallback(() => {
    navigate(`/v2/applications/${application}/api-submissions`);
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
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" buttonProps={{ onClick: gotoApplicationSummary }} />
        <PageTitle title={'Submit to Lender via API'} />
      </PageHeader>
      <PageContent height={'100%'}>
        <SubmitViaApiResultContent lenderSubmission={lenderSubmission} />
      </PageContent>
    </PageContainer>
  );
};
