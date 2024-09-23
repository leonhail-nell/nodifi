import { AdditionalInformationSchemaType } from '@/schemas';

export interface AdditionalInformationProps {
  kindId?: string;
  parentKindId?: string;
}

export type AdditionalInformationType = {
  additionalInformation: AdditionalInformationSchemaType;
};
