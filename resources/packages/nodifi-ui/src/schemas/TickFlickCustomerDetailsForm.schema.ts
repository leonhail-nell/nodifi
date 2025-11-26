import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import z from 'zod';

export const tickFlickCustomerDetailsFormSchema = z.object({
  firstName: z.string().min(1, {
    error: 'First Name is required',
  }),
  lastName: z.string().min(1, {
    error: 'Last Name is required',
  }),
  mobileNumber: z
    .string()
    .min(1, {
      error: 'Mobile Number is required',
    })
    .refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' }),
  otherContactNumber: z
    .string()
    .refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' })
    .or(z.literal('')),
  email: z
    .string()
    .min(1, {
      error: 'Email is required',
    })
    .email(),
  submissionNotes: z.string().min(1, {
    error: 'Submission Notes is required',
  }),
});

export type TickFlickCustomerDetailsFormSchemaType = z.infer<typeof tickFlickCustomerDetailsFormSchema>;
