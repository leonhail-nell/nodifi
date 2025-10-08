import { Stack, Typography } from '@mui/material';
import { isCentrelinkComplete } from '@nodifi/utils';
import { useCallback } from 'react';
import { useBankStatementsIframeResizer, usePostMessages } from '../../hooks';
import { BankStatementsSecurityInformation } from './BankStatementsSecurityInformation.component';

interface BankStatementsCentrelinkIframeProps {
  url: string;
  individuals: string[];
  onComplete: () => void;
}

export const BankStatementsCentrelinkIframe = ({
  url,
  individuals,
  onComplete,
}: BankStatementsCentrelinkIframeProps) => {
  const { handleIframeLoaded } = useBankStatementsIframeResizer();

  const handleMessage = useCallback(
    (message: MessageEvent<unknown>) => {
      if (isCentrelinkComplete(message)) {
        onComplete();
      }
    },
    [onComplete]
  );

  usePostMessages(url, handleMessage);

  return (
    <Stack spacing={4}>
      <Typography>Please login to any Centrelink accounts for the individuals listed.</Typography>

      <Stack>
        {individuals.map((name, index) => (
          <Typography key={index} variant="body2">
            {name}
          </Typography>
        ))}
      </Stack>

      <iframe
        width="100%"
        height="100%"
        src={url}
        onLoad={handleIframeLoaded}
        style={{ overflow: 'hidden', border: 'none' }}
      ></iframe>

      <BankStatementsSecurityInformation />
    </Stack>
  );
};
