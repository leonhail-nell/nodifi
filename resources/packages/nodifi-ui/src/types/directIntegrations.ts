import { UseFormHandleSubmit } from 'react-hook-form';
import { LenderSpecificDataSchemaType } from '../schemas/LenderSpecificData.schema';

export type LenderSpecificFormHandleSubmit = UseFormHandleSubmit<LenderSpecificDataSchemaType>;

export type LenderSpecificFormProps = {
  setHandleSubmit: (handleSubmit: LenderSpecificFormHandleSubmit) => void;
};
