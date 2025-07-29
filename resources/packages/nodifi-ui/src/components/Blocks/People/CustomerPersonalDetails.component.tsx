import { Stack } from '@mui/material';
import { TypeOfNodifiEnumValuesCountry, TypeOfNodifiEnumValuesState } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../../constants';
import { useDeleteAddress, useModal, usePersonAddresses } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { CitizenshipInformation } from './CitizenshipInformation.component';
import { CustomerAddressHistory } from './CustomerAddressHistory.component';
import { CustomerCreditInformation } from './CustomerCreditInformation.component';
import { CustomerIdInformation } from './CustomerIdInformation.component';
import { Dependants } from './Dependants.component';
import { EditAddressDrawer } from './EditAddressDrawer.component';
import { PeopleDetails } from './PeopleDetails.component';

export const CustomerPersonalDetails = ({
  applicationId,
  personId,
  passportCountryOfIssue,
  driversLicenceState,
}: {
  applicationId: string;
  personId: string;
  passportCountryOfIssue?: TypeOfNodifiEnumValuesCountry;
  driversLicenceState?: TypeOfNodifiEnumValuesState;
}) => {
  const { addNotification } = useNotifications();
  const [editAddressId, setEditAddressId] = useState<string>();

  const { data: addressHistory } = usePersonAddresses(applicationId, personId);
  const { mutate: deleteAddress } = useDeleteAddress();

  const [openAddAddress] = useModal(Modal.PeopleAddAddress);
  const [openEditAddress, closeEditAddress] = useModal(Modal.PeopleEditAddress);

  const handleOpenEditAddress = useCallback(
    (id?: string | null) => {
      setEditAddressId(id ?? undefined);
      openEditAddress();
    },
    [openEditAddress]
  );

  const handleDeleteAddress = useCallback(() => {
    if (!applicationId || !editAddressId || !personId) {
      return;
    }

    deleteAddress(
      {
        application: applicationId,
        person: personId,
        occupancy: editAddressId,
      },
      {
        onSuccess: () => {
          addNotification({ severity: 'success', title: 'Address deleted successfully' });
          closeEditAddress();
        },
        onError: () => addNotification({ severity: 'error', title: 'Failed to delete address' }),
      }
    );
  }, [addNotification, applicationId, closeEditAddress, deleteAddress, editAddressId, personId]);

  const hasCurrentAddress = useMemo(() => {
    return !!addressHistory?.addresses?.find((address) => address.type === 'Current');
  }, [addressHistory?.addresses]);

  const earliestOccupancyStartDate = useMemo(() => {
    if (!addressHistory?.addresses || addressHistory.addresses.length === 0) return;

    return addressHistory.addresses.reduce((latest, current) => {
      const currentStartDate = new Date(current.startDate ?? '');
      return currentStartDate < latest ? currentStartDate : latest;
    }, new Date());
  }, [addressHistory?.addresses]);

  return (
    <Stack spacing={2}>
      <PeopleDetails />

      <Dependants showDescription />

      <CitizenshipInformation />

      <CustomerIdInformation
        applicationId={applicationId}
        personId={personId}
        driversLicenceState={driversLicenceState}
        passportCountryOfIssue={passportCountryOfIssue}
      />

      <CustomerCreditInformation />

      <CustomerAddressHistory
        addressHistory={addressHistory}
        onEdit={handleOpenEditAddress}
        onAddAddress={openAddAddress}
      />

      <EditAddressDrawer
        applicationId={applicationId}
        personId={personId}
        addressId={editAddressId}
        onClose={() => setEditAddressId(undefined)}
        onDelete={handleDeleteAddress}
      />
      <EditAddressDrawer
        applicationId={applicationId}
        personId={personId}
        addAddress
        prefilledEndDate={earliestOccupancyStartDate}
        hasCurrentAddress={hasCurrentAddress}
      />
    </Stack>
  );
};
