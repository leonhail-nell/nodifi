import { EquifaxEnumsCollateralClass } from '@nodifi/types';
import { SecuritiesEditFormSchemaType } from '@nodifi/ui';
import { UseFormSetValue } from 'react-hook-form';

interface IHandleChangeSearchTerm {
  setValue: UseFormSetValue<SecuritiesEditFormSchemaType>;
  collateralClass: string;
  value: string;
}

export const handleChangeSearchTerm = ({ setValue, collateralClass, value }: IHandleChangeSearchTerm) => {
  switch (collateralClass) {
    case EquifaxEnumsCollateralClass.MotorVehicle:
      setValue('additionalInformation.vin', value);
      break;
    case EquifaxEnumsCollateralClass.Watercraft:
      setValue('additionalInformation.hin', value);
      break;
    default:
      setValue('additionalInformation.serialNumber', value);
  }
};
