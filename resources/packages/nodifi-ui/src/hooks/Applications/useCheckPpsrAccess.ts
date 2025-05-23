import { EquifaxEnumsCollateralClass, EquifaxEnumsSerialNumberType } from '@nodifi/types';
import { useMemo } from 'react';
import { getEquifaxCollateralClassByKind } from '../../constants';
import { useCurrentUser } from '../useCurrentUser';

interface useCheckPpsrAccessProps {
  kind?: string;
  vin?: string;
  hin?: string;
  serialNumber?: string;
  engineNumber?: string;
}

export const useCheckPpsrAccess = ({ kind, vin, hin, serialNumber, engineNumber }: useCheckPpsrAccessProps) => {
  const { data: currentUser } = useCurrentUser();

  const collateralClass = useMemo(() => {
    if (!kind) return null;
    return getEquifaxCollateralClassByKind(kind);
  }, [kind]);

  const identifier = useMemo(() => {
    if (!collateralClass) return '';

    switch (collateralClass) {
      case EquifaxEnumsCollateralClass.MotorVehicle:
        return vin || serialNumber || engineNumber;
      case EquifaxEnumsCollateralClass.Watercraft:
        return hin || engineNumber;
      case EquifaxEnumsCollateralClass.OtherGoods:
        return serialNumber;
    }
  }, [collateralClass, vin, hin, serialNumber, engineNumber]);

  const identifierType = useMemo(() => {
    switch (collateralClass) {
      case EquifaxEnumsCollateralClass.MotorVehicle:
        return vin ? EquifaxEnumsSerialNumberType.Vin : EquifaxEnumsSerialNumberType.Unsupported;
      case EquifaxEnumsCollateralClass.Watercraft:
        return hin ? EquifaxEnumsSerialNumberType.Hin : EquifaxEnumsSerialNumberType.OfficialNumber;
      case EquifaxEnumsCollateralClass.OtherGoods:
        return EquifaxEnumsSerialNumberType.OfficialNumber;
      default:
        return EquifaxEnumsSerialNumberType.Vin;
    }
  }, [collateralClass, vin, hin]);

  const accessPpsrReports = useMemo(() => {
    return Boolean(
      currentUser?.user?.defaultGroup?.canUseEquifax &&
        collateralClass &&
        currentUser?.user?.features?.equifaxForApplications
    );
  }, [
    collateralClass,
    currentUser?.user?.defaultGroup?.canUseEquifax,
    currentUser?.user?.features?.equifaxForApplications,
  ]);

  return {
    accessPpsrReports,
    collateralClass,
    identifierType,
    identifier,
  };
};
