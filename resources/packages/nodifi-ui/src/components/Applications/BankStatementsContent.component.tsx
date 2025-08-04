import { Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { useStepper } from '../../hooks';
import { BankStatementsBegin } from '../BankStatements/BankStatementsBegin.component';
import { BankStatementsCentrelink } from '../BankStatements/BankStatementsCentrelink.component';
import { BankStatementsCentrelinkComplete } from '../BankStatements/BankStatementsCentrelinkComplete.component';
import { BankStatementsCentrelinkIframe } from '../BankStatements/BankStatementsCentrelinkIframe.component';
import { BankStatementsComplete } from '../BankStatements/BankStatementsComplete.component';
import { BankStatementsMultibankIframe } from '../BankStatements/BankStatementsMultibankIframe.component';

interface BankStatementsContentProps {
  multibankIframeUrl: string;
  centrelinkIframeUrl: string;
  individuals: string[];
  businesses: string[];
}

export const BankStatementsContent = ({
  multibankIframeUrl,
  centrelinkIframeUrl,
  individuals,
  businesses,
}: BankStatementsContentProps) => {
  const stepper = useStepper({
    begin: {},
    check: {},
    centrelink: {},
    centrelinkComplete: {},
    multibank: {},
    complete: {},
  });

  const [isPrimarySubmitted, setIsPrimarySubmitted] = useState(false);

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
    <Stack spacing={3} height="100%">
      {stepper.isCurrent('begin') && (
        <BankStatementsBegin onBegin={handleBegin} individuals={individuals} businesses={businesses} />
      )}

      {stepper.isCurrent('check') && <BankStatementsCentrelink onSelection={handleCheck} individuals={individuals} />}

      {stepper.isCurrent('centrelink') && (
        <BankStatementsCentrelinkIframe
          url={centrelinkIframeUrl}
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
          url={multibankIframeUrl}
          individuals={individuals}
          businesses={businesses}
          onComplete={() => stepper.goToNext()}
        />
      )}

      {stepper.isCurrent('complete') && <BankStatementsComplete />}
    </Stack>
  );
};
