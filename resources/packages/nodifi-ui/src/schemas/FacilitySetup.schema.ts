import { EnumsCommercialLendingFacilityType } from '@nodifi/types';
import z from 'zod';

export const facilitySetupSchema = z.object({
  facilityType: z.nativeEnum(EnumsCommercialLendingFacilityType),
});

export type FacilitySetupSchemaType = z.infer<typeof facilitySetupSchema>;
