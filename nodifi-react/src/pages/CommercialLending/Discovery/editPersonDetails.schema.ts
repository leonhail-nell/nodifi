import { citizenshipInformationSchema } from '@/components/Blocks/People/CitizenshipInformation/CitizenshipInformation.schema';
import { creditInformationSchema } from '@/components/Blocks/People/CreditInformation/CreditInformation.schema';
import { dependantsSchema } from '@/components/Blocks/People/Dependants/Dependants.schema';
import { peopleDetailsSchema } from '@/components/Blocks/People/PeopleDetails/PeopleDetails.schema';
import { z } from 'zod';
import { idInformationSchema } from '../../../components/Blocks/People/IdInformation/IdInformation.schema';

export const editPersonDetailsSchema = z.object({
  personalDetails: peopleDetailsSchema,
  dependants: dependantsSchema,
  citizenshipInformation: citizenshipInformationSchema,
  idInformation: idInformationSchema,
  creditInformation: creditInformationSchema,
});

export type EditPersonDetailsSchemaType = z.infer<typeof editPersonDetailsSchema>;
