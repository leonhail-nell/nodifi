import CheckCircleOutline from '@mui/icons-material/CheckCircleOutline';
import HighlightOff from '@mui/icons-material/HighlightOff';
import { FormLabel, LinearProgress, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { PASSWORD_VALIDATION } from '../../../constants';

type PasswordResetFormRequirementsProps = {
  password: string;
  repeatPassword: string;
};

export const ResetPasswordFormRequirements = ({ password, repeatPassword }: PasswordResetFormRequirementsProps) => {
  const requirements = useMemo(
    () => ({
      minLength: password.length >= PASSWORD_VALIDATION.MIN_LENGTH,
      uppercase: PASSWORD_VALIDATION.UPPERCASE.test(password),
      specialChar: PASSWORD_VALIDATION.SPECIAL_CHAR.test(password),
      number: PASSWORD_VALIDATION.NUMBER.test(password),
      match: password === repeatPassword && password && repeatPassword,
    }),
    [password, repeatPassword]
  );

  const isValid = useCallback((isValid: boolean) => {
    return isValid ? (
      <CheckCircleOutline fontSize="small" color={'success'} />
    ) : (
      <HighlightOff fontSize="small" color={'error'} />
    );
  }, []);

  const progress = useMemo(() => {
    const values = Object.values(requirements);
    return values.filter(Boolean).length * (100 / values.length);
  }, [requirements]);

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <FormLabel>Password Strength and Requirements</FormLabel>
        <LinearProgress variant="determinate" value={progress} />
      </Stack>

      <Stack spacing={1}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {isValid(requirements.minLength)}
          <Typography color={'text.secondary'}>Minimum 12 characters</Typography>
        </Stack>

        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {isValid(requirements.uppercase)}
          <Typography color={'text.secondary'}>Contains 1 or more uppercase characters</Typography>
        </Stack>

        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {isValid(requirements.specialChar)}
          <Typography color={'text.secondary'}>Contains 1 or more special characters</Typography>
        </Stack>

        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {isValid(requirements.number)}
          <Typography color={'text.secondary'}>Contains 1 or more numbers</Typography>
        </Stack>

        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {isValid(!!password && !!repeatPassword && password === repeatPassword)}
          <Typography color={'text.secondary'}>Both passwords match</Typography>
        </Stack>
      </Stack>
    </Stack>
  );
};
