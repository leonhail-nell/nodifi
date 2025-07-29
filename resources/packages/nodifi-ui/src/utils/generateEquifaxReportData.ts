import { NodifiEnumValuesOccupancySituation, TypeOfNodifiEnumValuesGender } from '@nodifi/types';
import { EquifaxApplyPersonData } from '../types';

export const generatePersonData = (
  firstName: string,
  middleName: string,
  lastName: string,
  dateOfBirth: Date | null,
  gender: TypeOfNodifiEnumValuesGender | null,
  driversLicenceNumber: string,
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[],
  personId?: string
): EquifaxApplyPersonData => {
  const currentAddress = addresses?.find(
    (address: App.ApplicationForms.People.Data.Responses.OccupancyData) =>
      address.type === NodifiEnumValuesOccupancySituation.Current
  );

  const previousAddress = addresses
    ?.filter(
      (address: App.ApplicationForms.People.Data.Responses.OccupancyData) =>
        address.type === NodifiEnumValuesOccupancySituation.Previous
    )
    .sort((a, b) => new Date(b.endDate ?? '').getTime() - new Date(a.endDate ?? '').getTime())
    .at(0);

  const includePreviousAddress = Boolean(
    previousAddress &&
      previousAddress.address?.streetName &&
      previousAddress.address?.streetType &&
      previousAddress.address?.state
  );

  return {
    id: personId,
    firstName: firstName,
    middleName: middleName,
    lastName: lastName,
    fullName: [firstName, middleName, lastName].filter(Boolean).join(' '),
    dateOfBirth: dateOfBirth,
    gender: gender,
    driversLicenceNumber: driversLicenceNumber,
    currentAddress: {
      streetName: currentAddress?.address?.streetName ?? '',
      streetType: currentAddress?.address?.streetType ?? '',
      state: currentAddress?.address?.state ?? '',
      fullAddress: currentAddress?.address?.fullAddress ?? '',
    },
    ...(includePreviousAddress && {
      previousAddress: {
        streetName: previousAddress?.address?.streetName ?? '',
        streetType: previousAddress?.address?.streetType ?? '',
        state: previousAddress?.address?.state ?? '',
        fullAddress: previousAddress?.address?.fullAddress ?? '',
      },
    }),
  };
};
