import { Box, Button, Card, Checkbox, FormControlLabel, FormHelperText, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { SubmitHandler, useForm } from 'react-hook-form';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface FormInput {
  saved: boolean;
}

export const TwoFactorRecoveryCodesSetup = ({
  recoveryCodes,
  onFinish,
}: {
  recoveryCodes: string[];
  onFinish?: () => void;
}) => {
  const [copied, setCopied] = useState(false);
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<FormInput>();

  const onSubmit: SubmitHandler<FormInput> = () => onFinish?.();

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
      <Box>
        <FormControlLabel
          control={<Checkbox {...register('saved', { required: true })} />}
          label="I have saved my recovery codes in a safe place"
        />
        {errors.saved && (
          <FormHelperText error>Please confirm you have copied these codes into a safe place.</FormHelperText>
        )}
      </Box>
      <Stack direction={'row'} justifyContent={'flex-end'}>
        <Button
          variant={'contained'}
          color={'primary'}
          onClick={() => handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))()}
        >
          Finish Setup
        </Button>
      </Stack>
    </Stack>
  );
};
