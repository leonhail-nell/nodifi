import { Stack } from '@mui/material';
import { BankStatementsEnumsRequestType } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useStepper } from '../../hooks';
import { BankStatementsBegin } from './BankStatementsBegin.component';
import { BankStatementsCentrelink } from './BankStatementsCentrelink.component';
import { BankStatementsCentrelinkComplete } from './BankStatementsCentrelinkComplete.component';
import { BankStatementsCentrelinkIframe } from './BankStatementsCentrelinkIframe.component';
import { BankStatementsComplete } from './BankStatementsComplete.component';
import { BankStatementsMultibankIframe } from './BankStatementsMultibankIframe.component';

interface BankStatementsStepperProps {
  clientExperienceDetails: App.BankStatements.Data.Responses.ClientExperienceData;
  completeDescription?: string;
  application?: string;
}

export const BankStatementsStepper = ({
  clientExperienceDetails,
  completeDescription,
  application,
}: BankStatementsStepperProps) => {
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

  return (
    <Stack spacing={3} height={'100%'}>
      {stepper.isCurrent('begin') && (
        <BankStatementsBegin onBegin={handleBegin} individuals={individuals} businesses={businesses} />
      )}

      {stepper.isCurrent('check') && <BankStatementsCentrelink onSelection={handleCheck} individuals={individuals} />}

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

      {stepper.isCurrent('complete') && (
        <BankStatementsComplete application={application} completeDescription={completeDescription} />
      )}
    </Stack>
  );
};
