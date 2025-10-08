import { Stack, Typography } from '@mui/material';
import { isMultibankComplete } from '@nodifi/utils';
import { useCallback } from 'react';
import { useBankStatementsIframeResizer, usePostMessages } from '../../hooks';
import { BankStatementsSecurityInformation } from './BankStatementsSecurityInformation.component';

interface BankStatementsMultibankIframeProps {
  url: string;
  individuals: string[];
  businesses: string[];
  onComplete: () => void;
}

export const BankStatementsMultibankIframe = ({
  url,
  individuals,
  businesses,
  onComplete,
}: BankStatementsMultibankIframeProps) => {
  const { handleIframeLoaded } = useBankStatementsIframeResizer();

  const handleMessage = useCallback(
    (message: MessageEvent<unknown>) => {
      if (isMultibankComplete(message)) {
        onComplete();
      }
    },
    [onComplete]
  );

  usePostMessages(url, handleMessage);

  return (
    <Stack>
      <Stack spacing={4}>
        <Typography>Please include all bank accounts for the individuals and entities listed below.</Typography>

        <Stack>
          {individuals.map((name, index) => (
            <Typography key={index} variant="body2">
              {name}
            </Typography>
          ))}
          {businesses.map((name, index) => (
            <Typography key={index} variant="body2">
              {name}
            </Typography>
          ))}
        </Stack>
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
