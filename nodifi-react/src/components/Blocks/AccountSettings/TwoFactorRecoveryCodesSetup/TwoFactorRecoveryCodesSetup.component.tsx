import { LayoutGrid } from '@/components';
import { Box, Button, Card, Checkbox, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';

export const TwoFactorRecoveryCodesSetup = ({
  recoveryCodes,
  onFinish,
}: {
  recoveryCodes: string[];
  onFinish?: (value: boolean) => void;
}) => {
  const [saved, setSaved] = useState(false);
  const [copied, setCopied] = useState(false);

  const handleCopy = useCallback(() => {
    const htmlContent = document.getElementById('recoveryCode');
    if (htmlContent) {
      navigator.clipboard.writeText(htmlContent.innerText).then(() => setCopied(true));
    }
  }, [setCopied]);

  return (
    <Stack spacing={2}>
      <Typography>Please save your recovery codes in a safe place.</Typography>
      <Typography>
        These codes will only appear on this page and can not be accessed from your account later.
      </Typography>
      <Typography>
        If you loose access to your authentication method you can use these codes to recover access to your account.
      </Typography>
      <Card id={'recoveryCode'} variant={'outlined'} sx={(theme) => ({ padding: theme.spacing(4) })}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 3 }}>
          {recoveryCodes.map((code, index) => (
            <Typography key={`${code}-${index}`} textAlign={'center'}>
              {code}
            </Typography>
          ))}
        </LayoutGrid>
      </Card>
      <Box>
        <Button variant={'light'} color={'primary'} onClick={handleCopy}>
          {copied ? 'Copied!' : 'Copy'}
        </Button>
      </Box>
      <FormControlLabel
        control={<Checkbox value={saved} checked={saved} onChange={(_, value) => setSaved(value)} />}
        label="I have saved my recovery codes in a safe place"
      />
      <Stack direction={'row'} justifyContent={'flex-end'}>
        <Button variant={'contained'} color={'primary'} onClick={() => onFinish?.(true)}>
          Finish Setup
        </Button>
      </Stack>
    </Stack>
  );
};
