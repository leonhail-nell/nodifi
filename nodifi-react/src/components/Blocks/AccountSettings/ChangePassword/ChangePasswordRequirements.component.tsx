import { PasswordRequiremets, PasswordRequiremetsText } from '@/constants';
import { CheckCircleOutline, HighlightOff } from '@mui/icons-material';
import { FormLabel, LinearProgress, Stack, Typography } from '@mui/material';
import { passwordStrength } from 'check-password-strength';
import { useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ChangePasswordSchemaType } from './ChangePassword.schema';

export const ChangePasswordRequirements = () => {
  const { setError, clearErrors, watch } = useFormContext<ChangePasswordSchemaType>();

  const inputPassword = watch('newPassword');
  const confirmPassword = watch('confirmNewPassword');

  const result = inputPassword ? passwordStrength(inputPassword) : undefined;

  const progress = useMemo(() => (result ? (result?.id + 1) * 25 : 0), [result]);

  const requirements = useMemo(
    () =>
      PasswordRequiremets.map((requirement) => {
        switch (requirement.text) {
          case PasswordRequiremetsText.minimumCharacters:
            return {
              ...requirement,
              valid: () => inputPassword?.length >= 12,
            };
          case PasswordRequiremetsText.uppercaseCharacters:
            return {
              ...requirement,
              valid: () => /[A-Z]/.test(inputPassword),
            };
          case PasswordRequiremetsText.specialCharacters:
            return {
              ...requirement,
              valid: () => /[^A-Za-z0-9]/.test(inputPassword),
            };
          case PasswordRequiremetsText.numbers:
            return {
              ...requirement,
              valid: () => /\d/.test(inputPassword),
            };
          case PasswordRequiremetsText.matchPassword:
            if (!inputPassword || !confirmPassword) return requirement;
            return {
              ...requirement,
              valid: () => inputPassword === confirmPassword,
            };
          default:
            return requirement;
        }
      }),
    [inputPassword, confirmPassword]
  );

  useEffect(() => {
    const requirementsMet = requirements.every((requirement) => requirement.valid());
    if (!requirementsMet) {
      setError('newPassword', { message: 'Requirements were not met' });
    } else {
      clearErrors('newPassword');
    }
  }, [requirements, clearErrors, setError]);

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <FormLabel>Password Strength and Requirements</FormLabel>
        <LinearProgress variant="determinate" value={progress} />
      </Stack>
      <Stack spacing={1}>
        {requirements.map((req) => (
          <Stack direction={'row'} spacing={2}>
            {req.valid() ? (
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
