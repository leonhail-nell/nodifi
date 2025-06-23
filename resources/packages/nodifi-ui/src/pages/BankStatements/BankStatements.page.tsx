import { Stack } from '@mui/material';
import { useCallback, useState } from 'react';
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
  PageTitle,
} from '../../components';
import { useStepper } from '../../hooks';

interface BankStatementsProps {
  multibankIframeUrl: string;
  centrelinkIframeUrl: string;
  individuals: string[];
  businesses: string[];
}

export const BankStatements = ({
  multibankIframeUrl,
  centrelinkIframeUrl,
  individuals,
  businesses,
}: BankStatementsProps) => {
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
    <PageContainer size="sm">
      <PageHeader mt={0} mb={4}>
        <PageTitle title={stepper.isCurrent('complete') ? '' : 'Bank Statements Request'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={3} height="100%">
          {stepper.isCurrent('begin') && (
            <BankStatementsBegin onBegin={handleBegin} individuals={individuals} businesses={businesses} />
          )}

          {stepper.isCurrent('check') && (
            <BankStatementsCentrelink onSelection={handleCheck} individuals={individuals} />
          )}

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
      </PageContent>
    </PageContainer>
  );
};
