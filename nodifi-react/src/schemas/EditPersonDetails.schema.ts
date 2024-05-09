import { z } from 'zod';
import { citizenshipInformationSchema } from './CitizenshipInformation.schema';
import { creditInformationSchema } from './CreditInformation.schema';
import { dependantsSchema } from './Dependants.schema';
import { idInformationSchema } from './IdInformation.schema';
import { peopleDetailsSchema } from './PeopleDetails.schema';

export const editPersonDetailsSchema = z.object({
  personalDetails: peopleDetailsSchema,
  dependants: dependantsSchema,
  citizenshipInformation: citizenshipInformationSchema,
  idInformation: idInformationSchema,
  creditInformation: creditInformationSchema,
});

export type EditPersonDetailsSchemaType = z.infer<typeof editPersonDetailsSchema>;
