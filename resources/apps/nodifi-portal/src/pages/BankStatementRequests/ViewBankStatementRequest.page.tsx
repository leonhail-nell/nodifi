import { Stack, Typography } from '@mui/material';
import { BankStatementsEnumsRequestType } from '@nodifi/types';
import {
  BankStatementsBegin,
  BankStatementsCentrelink,
  BankStatementsCentrelinkComplete,
  BankStatementsCentrelinkIframe,
  BankStatementsComplete,
  BankStatementsMultibankIframe,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleMeta,
  useBankStatementClientExperienceDetails,
  useStepper,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

const ViewBankStatementRequest = () => {
  const { hashId } = useParams();

  const { data: clientExperienceDetails, isSuccess } = useBankStatementClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  const stepper = useStepper({
    begin: {},
    check: {},
    centrelink: {},
    centrelinkComplete: {},
    multibank: {},
    complete: {},
  });

  const [isPrimarySubmitted, setIsPrimarySubmitted] = useState(false);

  const individuals = useMemo(
    () =>
      clientExperienceDetails?.existingRequest.requestType === BankStatementsEnumsRequestType.Individual
        ? Object.values(clientExperienceDetails.existingRequest.subjects).map((s) => s.name)
        : [],
    [clientExperienceDetails]
  );

  const businesses = useMemo(
    () =>
      clientExperienceDetails?.existingRequest.requestType === BankStatementsEnumsRequestType.BusinessEntity
        ? Object.values(clientExperienceDetails.existingRequest.subjects).map((s) => s.name)
        : [],
    [clientExperienceDetails]
  );

  const handleBegin = useCallback(() => {
    stepper.goTo(individuals.length ? 'check' : 'multibank');
  }, [individuals, stepper]);

  const handleCheck = useCallback(
    (selection: boolean) => {
      stepper.goTo(selection ? 'centrelink' : 'multibank');
    },
    [stepper]
  );

  const handleCheckCentrelink = useCallback(
    (selection: boolean) => {
      setIsPrimarySubmitted(true);
      handleCheck(selection);
    },
    [handleCheck, setIsPrimarySubmitted]
  );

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

      <PageContent justifyContent={stepper.isCurrent('complete') ? 'center' : 'flex-start'}>
        <Stack spacing={3} height="100%">
          {stepper.isCurrent('begin') && (
            <BankStatementsBegin onBegin={handleBegin} individuals={individuals} businesses={businesses} />
          )}

          {stepper.isCurrent('check') && (
            <BankStatementsCentrelink onSelection={handleCheck} individuals={individuals} />
          )}

          {stepper.isCurrent('centrelink') && (
            <BankStatementsCentrelinkIframe
              url={clientExperienceDetails.centrelinkIframeUrl}
              individuals={individuals}
              onComplete={() => stepper.goToNext()}
            />
          )}

          {stepper.isCurrent('centrelinkComplete') && (
            <BankStatementsCentrelinkComplete
              isPrimarySubmitted={isPrimarySubmitted}
              individuals={individuals}
              onSelection={handleCheckCentrelink}
            />
          )}

          {stepper.isCurrent('multibank') && (
            <BankStatementsMultibankIframe
              url={clientExperienceDetails.multibankIframeUrl}
              individuals={individuals}
              businesses={businesses}
              onComplete={() => stepper.goToNext()}
            />
          )}

          {stepper.isCurrent('complete') && <BankStatementsComplete />}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default ViewBankStatementRequest;
