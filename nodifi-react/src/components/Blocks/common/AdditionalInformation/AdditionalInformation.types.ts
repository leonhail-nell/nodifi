import { AdditionalInformationSchemaType } from './AdditionalInformation.schema';

export interface AdditionalInformationProps {
  kindId: string;
  parentKindId: string;
}

export type AdditionalInformationType = {
  additionalInformation: AdditionalInformationSchemaType;
};
