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
import { useModal, useNode } from '@/hooks';
import { Stack } from '@mui/material';
import { useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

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
  const { application, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const personId = node?.entity.id;

  const handleOpenEditAddress = (id?: string | null) => {
    setEditAddressId(id ?? undefined);
    openEditAddress();
  };

  const hasCurrentAddress = useMemo(() => {
    return !!addresses?.find((address) => address.type === 'Current');
  }, [addresses]);

  const earliestOccupancyStartDate = useMemo(() => {
    if (!addresses || addresses.length === 0) return;

    return addresses?.reduce((latest, current) => {
      const currentStartDate = new Date(current.startDate ?? '');
      return currentStartDate < latest ? currentStartDate : latest;
    }, new Date());
  }, [addresses]);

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

      <EditAddressDrawer
        personId={node?.entity.id}
        addressId={editAddressId}
        onClose={() => setEditAddressId(undefined)}
      />
      <EditAddressDrawer
        personId={personId}
        addAddress
        prefilledEndDate={earliestOccupancyStartDate}
        hasCurrentAddress={hasCurrentAddress}
      />
      <CopyExistingAddressDrawer personId={personId} />
      <CopyApplicantAddressHistoryDrawer personId={personId} />
    </>
  );
};
