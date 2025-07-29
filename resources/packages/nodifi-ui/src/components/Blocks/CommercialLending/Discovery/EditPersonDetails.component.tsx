import { Stack } from '@mui/material';
import { useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../../constants';
import { useModal, useNode } from '../../../../hooks';
import { AddressHistory, AddressHistoryProps } from '../../People/AddressHistory.component';
import { CitizenshipInformation } from '../../People/CitizenshipInformation.component';
import { CopyApplicantAddressHistoryDrawer } from '../../People/CopyApplicantAddressHistoryDrawer.component';
import { CopyExistingAddressDrawer } from '../../People/CopyExistingAddressDrawer.component';
import { CreditInformation } from '../../People/CreditInformation.component';
import { Dependants } from '../../People/Dependants.component';
import { EditAddressDrawer } from '../../People/EditAddressDrawer.component';
import { IdInformation } from '../../People/IdInformation.component';
import { PeopleDetails } from '../../People/PeopleDetails.component';

export interface EditPersonDetailsProps {
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[];
  onDeleteAddress?: AddressHistoryProps['onDelete'];
}

export const EditPersonDetails = ({ addresses, onDeleteAddress }: EditPersonDetailsProps) => {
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

        <IdInformation />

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
        applicationId={application}
        personId={node?.entity.id}
        addressId={editAddressId}
        onClose={() => setEditAddressId(undefined)}
      />
      <EditAddressDrawer
        applicationId={application}
        personId={personId}
        addAddress
        prefilledEndDate={earliestOccupancyStartDate}
        hasCurrentAddress={hasCurrentAddress}
      />
      <CopyExistingAddressDrawer personId={personId} hasCurrentAddress={hasCurrentAddress} />
      <CopyApplicantAddressHistoryDrawer personId={personId} />
    </>
  );
};
