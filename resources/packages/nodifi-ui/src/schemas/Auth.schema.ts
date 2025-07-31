import { z } from 'zod';
import { PASSWORD_VALIDATION } from '../constants';

export const loginFormSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(1, 'Password is required'),
});

export const passwordSchema = z
  .string()
  .min(PASSWORD_VALIDATION.MIN_LENGTH, 'Password must be at least 12 characters')
  .regex(PASSWORD_VALIDATION.UPPERCASE, 'Password must contain at least one uppercase letter')
  .regex(PASSWORD_VALIDATION.NUMBER, 'Password must contain at least one number')
  .regex(PASSWORD_VALIDATION.SPECIAL_CHAR, 'Password must contain at least one special character');

export const resetPasswordFormSchema = z
  .object({
    email: z.string().email('Invalid email address'),
    password: passwordSchema,
    repeatPassword: passwordSchema,
  })
  .refine((data) => data.password === data.repeatPassword, {
    message: 'Passwords must match',
    path: ['repeatPassword'],
  });

export const accountCreatedFormSchema = z
  .object({
    email: z.string().email('Invalid email address'),
    password: passwordSchema,
    repeatPassword: passwordSchema,
    termsOfUse: z.boolean().refine((val) => val === true, {
      message: 'Please agree to the Privacy Policy and Terms and Conditions of Use to continue',
    }),
  })
  .refine((data) => data.password === data.repeatPassword, {
    message: 'Passwords must match',
    path: ['repeatPassword'],
  });

export const verifyCodeSchema = z.object({
  code: z.string().min(1, 'Authentication code is required.'),
});

export const twoFactorRecoveryCodeFormSchema = z.object({
  recoveryCode: z.string().min(1, 'Recovery code is required.'),
});

export const twoFactoryRecoveryCodesFormSchema = z.object({
  savedCodes: z.boolean().refine((val) => val === true, {
    message: 'You must confirm that you have saved the recovery codes',
  }),
});

export const twoFactorSetupFormSchema = z.object({
  code: z.string().min(1, 'Verification code is required'),
});

export const accountSecurityChangePasswordFormSchema = z
  .object({
    currentPassword: z.string().min(1, 'Current password is required.'),
    password: passwordSchema,
    passwordConfirmation: passwordSchema,
  })
  .refine((data) => data.password === data.passwordConfirmation, {
    message: 'Passwords must match',
    path: ['passwordConfirmation'],
  });

export type AccountSecurityChangePasswordFormSchemaType = z.infer<typeof accountSecurityChangePasswordFormSchema>;

export const accountSecurityResetTwoFactorFormSchema = z.object({
  currentPassword: z.string().min(1, 'Current password is required.'),
});

export type AccountSecurityResetTwoFactorFormSchema = z.infer<typeof accountSecurityResetTwoFactorFormSchema>;
