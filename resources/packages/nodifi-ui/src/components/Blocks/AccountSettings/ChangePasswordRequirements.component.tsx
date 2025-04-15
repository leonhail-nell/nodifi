import CheckCircleOutline from '@mui/icons-material/CheckCircleOutline';
import HighlightOff from '@mui/icons-material/HighlightOff';
import { FormLabel, LinearProgress, Stack, Typography } from '@mui/material';
import { passwordStrength } from 'check-password-strength';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ChangePasswordSchemaType } from '../../../schemas/ChangePassword.schema';
import { passwordRequirements } from '../../../utils';

export const ChangePasswordRequirements = () => {
  const { watch } = useFormContext<ChangePasswordSchemaType>();

  const inputPassword = watch('newPassword');
  const confirmPassword = watch('confirmNewPassword');

  const result = inputPassword ? passwordStrength(inputPassword) : undefined;

  const progress = useMemo(() => (result ? (result?.id + 1) * 25 : 0), [result]);

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <FormLabel>Password Strength and Requirements</FormLabel>
        <LinearProgress variant="determinate" value={progress} />
      </Stack>
      <Stack spacing={1}>
        {passwordRequirements(inputPassword, confirmPassword).map((req) => (
          <Stack direction={'row'} spacing={2}>
            {req.valid ? (
              <CheckCircleOutline fontSize="small" color={'success'} />
            ) : (
              <HighlightOff fontSize="small" color={'error'} />
            )}
            <Typography color={'text.secondary'}>{req.text}</Typography>
          </Stack>
        ))}
      </Stack>
    </Stack>
  );
};
