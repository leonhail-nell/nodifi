import { Stack } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import {
  BankStatementsBegin,
  BankStatementsCentrelink,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useStepper } from '../../hooks';

interface BankStatementsProps {
  iframeUrl: string;
  individuals: string[];
  businesses: string[];
}

export const BankStatements = ({ iframeUrl, individuals, businesses }: BankStatementsProps) => {
  const [withCentrelink, setWithCentrelink] = useState(false);

  const iframeUrlWithCentrelink = useMemo(
    () => `${iframeUrl}?withCentrelink=${withCentrelink}`,
    [iframeUrl, withCentrelink]
  );

  const stepper = useStepper({
    begin: {},
    centrelink: {},
    bankStatements: {},
  });

  const handleBegin = useCallback(() => {
    stepper.goTo(individuals.length ? 'centrelink' : 'bankStatements');
  }, [individuals, stepper]);

  const handleSelection = useCallback(
    (selection: boolean) => {
      setWithCentrelink(selection);
      stepper.goToNext();
    },
    [stepper, setWithCentrelink]
  );

  return (
    <PageContainer size="sm">
      <PageHeader mt={0} mb={4}>
        <PageTitle title="Bank Statements Request" />
      </PageHeader>

      <PageContent>
        <Stack spacing={3} height="100%">
          {stepper.isCurrent('begin') && (
            <BankStatementsBegin onBegin={handleBegin} individuals={individuals} businesses={businesses} />
          )}

          {stepper.isCurrent('centrelink') && (
            <BankStatementsCentrelink onSelection={handleSelection} individuals={individuals} />
          )}

          {stepper.isCurrent('bankStatements') && (
            <iframe width="100%" height="100%" src={iframeUrlWithCentrelink}></iframe>
          )}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
