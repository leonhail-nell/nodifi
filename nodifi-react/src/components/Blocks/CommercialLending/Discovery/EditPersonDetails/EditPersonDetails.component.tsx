import {
  AddressHistory,
  AddressHistoryProps,
  CitizenshipInformation,
  CopyApplicantAddressHistoryDrawer,
  CopyExistingAddressDrawer,
  CreditInformation,
  Dependants,
  EditAddressDrawer,
  IdInformation,
  IdInformationProps,
  PeopleDetails,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Stack } from '@mui/material';
import { useState } from 'react';

export interface EditPersonDetailsProps {
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[];
  idOptionsState: IdInformationProps['state'];
  onDeleteAddress?: AddressHistoryProps['onDelete'];
  setIdOptionsState: IdInformationProps['stateSetter'];
}

export const EditPersonDetails = ({
  addresses,
  idOptionsState,
  setIdOptionsState,
  onDeleteAddress,
}: EditPersonDetailsProps) => {
  const [openEditAddress] = useModal(Modal.PeopleEditAddress);
  const [openAddAddress] = useModal(Modal.PeopleAddAddress);
  const [openCopyApplicantDrawer] = useModal(Modal.PeopleCopyApplicantAddressHistory);
  const [openCopyExistingDrawer] = useModal(Modal.PeopleCopyExistingAddress);
  const [editAddressId, setEditAddressId] = useState<string>();

  const handleOpenEditAddress = (id?: string | null) => {
    setEditAddressId(id ?? undefined);
    openEditAddress();
  };

  return (
    <>
      <Stack spacing={1}>
        <PeopleDetails />

        <Dependants />

        <CitizenshipInformation />

        <IdInformation state={idOptionsState} stateSetter={setIdOptionsState} />

        <CreditInformation />

        <AddressHistory
          addresses={addresses}
          onEdit={handleOpenEditAddress}
          onAddAddress={openAddAddress}
          onCopyExistingAddress={openCopyExistingDrawer}
          onCopyApplicantAddressHistory={openCopyApplicantDrawer}
          onDelete={onDeleteAddress}
        />
      </Stack>

      <EditAddressDrawer addressId={editAddressId} onClose={() => setEditAddressId(undefined)} />
      <EditAddressDrawer addAddress />
      <CopyExistingAddressDrawer />
      <CopyApplicantAddressHistoryDrawer />
    </>
  );
};
