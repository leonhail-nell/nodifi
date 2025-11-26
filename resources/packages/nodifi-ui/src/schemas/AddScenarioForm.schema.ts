import { isValidABN } from '@nodifi/utils';
import z from 'zod';

export const addScenarioFormSchema = z.object({
  name: z.string().min(1, { error: 'Name is required' }),
  scenarioDescription: z.string().min(1, { error: 'Scenario Description is required' }),
  abn: z
    .string()
    .min(1, { error: 'ABN is required' })
    .refine(isValidABN, { error: 'Please enter valid ABN' })
    .or(z.undefined()),
  gstRegistered: z.boolean().or(z.undefined()),
  financesAvailable: z.string().min(1, { error: 'Finances Available is required' }).or(z.undefined()),
  strengths: z.string().min(1, { error: 'Strengths is required' }),
  concerns: z.string().min(1, { error: 'Concern is required' }),
  additionalInformation: z.string().min(1, { error: 'Addition Information is required' }),
});

export type AddScenarioFormSchemaType = z.infer<typeof addScenarioFormSchema>;
