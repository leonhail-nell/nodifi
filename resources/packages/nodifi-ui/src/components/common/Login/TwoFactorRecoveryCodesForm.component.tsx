import { zodResolver } from '@hookform/resolvers/zod';
import ContentCopy from '@mui/icons-material/ContentCopy';
import { Alert, Box, Button, FormControlLabel, Grid2 as Grid, Stack, Tooltip, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { z } from 'zod';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { AuthLayout } from './AuthLayout.component';

const twoFactoryRecoveryCodesFormSchema = z.object({
  savedCodes: z.boolean().refine((val) => val === true, {
    message: 'You must confirm that you have saved the recovery codes',
  }),
});

type TwoFactorRecoveryCodesFormProps = {
  recoveryCodes: string[];
  backToLoginPath: string;
};

export const TwoFactorRecoveryCodesForm = ({ recoveryCodes, backToLoginPath }: TwoFactorRecoveryCodesFormProps) => {
  const navigate = useNavigate();
  const [copied, setCopied] = useState(false);
  const {
    handleSubmit,
    control,
    formState: { errors },
  } = useForm<{
    savedCodes: boolean;
  }>({
    defaultValues: {
      savedCodes: false,
    },
    resolver: zodResolver(twoFactoryRecoveryCodesFormSchema),
  });

  const handleCopy = useCallback(async () => {
    try {
      await navigator.clipboard.writeText(recoveryCodes.join(', '));
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    } catch (err) {
      console.error('Failed to copy text: ', err);
    }
  }, [recoveryCodes]);

  const onSubmit = useCallback(() => {
    handleSubmit(
      () => navigate('/'),
      (errors) => {
        console.error('Form errors: ', errors);
      }
    )();
  }, [handleSubmit, navigate]);

  return (
    <AuthLayout backToLoginPath={backToLoginPath}>
      <Typography variant="h2">Recovery Codes</Typography>

      <Stack spacing={1}>
        <Typography>
          Please save your recovery codes in a safe place. These codes will only appear once on this page and can not be
          accessed from your account later.
        </Typography>

        <Typography>
          If you loose access to your 2-factor authentication method these codes can be used to recover access to your
          account.
        </Typography>
      </Stack>

      <Box border={1} borderRadius={1} padding={4} borderColor={(theme) => theme.palette.grey[300]}>
        <Grid container spacing={2}>
          {recoveryCodes?.map((code) => (
            <Grid key={code} size={6} textAlign={'center'}>
              {code}
            </Grid>
          ))}
        </Grid>
      </Box>

      <Box>
        <Tooltip title={'Copied to clipboard'} open={copied} placement={'top'}>
          <Button variant={'contained'} startIcon={<ContentCopy />} onClick={handleCopy}>
            Copy Codes
          </Button>
        </Tooltip>
      </Box>

      <Stack spacing={2} component={'form'} onSubmit={handleSubmit(onSubmit)}>
        <FormControlLabel
          label={'I have saved my recovery codes in a safe place'}
          control={<CheckboxField control={control} name={'savedCodes'} />}
        />

        {!!errors.savedCodes && (
          <Alert severity={'error'}>Please confirm you have saved your recovery codes in a safe place.</Alert>
        )}

        <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
          <Button variant={'contained'} color={'primary'} type={'submit'}>
            Finish Setup
          </Button>
        </Stack>
      </Stack>
    </AuthLayout>
  );
};
