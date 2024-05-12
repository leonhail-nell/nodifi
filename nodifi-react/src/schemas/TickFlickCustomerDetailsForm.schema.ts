import { isValidAustralianPhoneNumber } from '@/utils/common';
import z from 'zod';

export const tickFlickCustomerDetailsFormSchema = z.object({
  firstName: z.string().min(1, {
    message: 'First Name is required',
  }),
  lastName: z.string().min(1, {
    message: 'Last Name is required',
  }),
  mobileNumber: z
    .string()
    .min(1, {
      message: 'Mobile Number is required',
    })
    .refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }),
  otherContactNumber: z
    .string()
    .refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' })
    .or(z.literal('')),
  email: z
    .string()
    .min(1, {
      message: 'Email is required',
    })
    .email(),
  submissionNotes: z.string().min(1, {
    message: 'Submission Notes is required',
  }),
});

export type TickFlickCustomerDetailsFormSchemaType = z.infer<typeof tickFlickCustomerDetailsFormSchema>;
