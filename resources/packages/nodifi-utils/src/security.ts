import { EquifaxEnumsCollateralClass } from '@nodifi/types';
import { SecuritiesEditFormSchemaType } from '@nodifi/ui';
import { UseFormSetValue } from 'react-hook-form';

interface handleChangeSearchTerm {
  setValue: UseFormSetValue<SecuritiesEditFormSchemaType>;
  collateralClass: string;
  value: string;
}

export const handleChangeSearchTerm = ({ setValue, collateralClass, value }: handleChangeSearchTerm) => {
  switch (collateralClass) {
    case EquifaxEnumsCollateralClass.MotorVehicle:
      setValue('additionalInformation.vin', value);
    case EquifaxEnumsCollateralClass.Watercraft:
      setValue('additionalInformation.hin', value);
    default:
      setValue('additionalInformation.serialNumber', value);
  }
};
