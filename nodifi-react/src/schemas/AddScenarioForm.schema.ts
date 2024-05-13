import { isValidABN } from '@/utils/common';
import z from 'zod';

export const addScenarioFormSchema = z.object({
  name: z.string().min(1, { message: 'Name is required' }),
  scenarioDescription: z.string().min(1, { message: 'Scenario Description is required' }),
  abn: z
    .string()
    .min(1, { message: 'ABN is required' })
    .refine(isValidABN, { message: 'Please enter valid ABN' })
    .or(z.undefined()),
  gstRegistered: z.boolean().or(z.undefined()),
  financesAvailable: z.string().min(1, { message: 'Finances Available is required' }).or(z.undefined()),
  strengths: z.string().min(1, { message: 'Strengths is required' }),
  concerns: z.string().min(1, { message: 'Concern is required' }),
  additionalInformation: z.string().min(1, { message: 'Addition Information is required' }),
});

export type AddScenarioFormSchemaType = z.infer<typeof addScenarioFormSchema>;
