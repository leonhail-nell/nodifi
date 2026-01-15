import RemoveCircleOutlineOutlinedIcon from '@mui/icons-material/RemoveCircleOutlineOutlined';
import { Stack, Typography } from '@mui/material';
import { TypeOfCrmDealsEnumDealRole } from '@nodifi/types';
import { useCallback, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useDeleteRelatedContact, useModal, useUpdateRelatedContact, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { RelatedContactDetails } from './RelatedContactDetails.component';

interface EditRelatedContactDrawerProps {
  contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData | null;
}

export const EditRelatedContactDrawer = ({ contact }: EditRelatedContactDrawerProps) => {
  const { application } = useValidatedParams('application');
  const [, close, isOpen] = useModal(Modal.EditRelatedContactDrawer);

  const [selectedDealRoles, setSelectedDealRoles] = useState<TypeOfCrmDealsEnumDealRole[]>([]);
  const { addNotification } = useNotifications();

  const { mutate: updateRelatedContact, isPending: isUpdatingRelatedContact } = useUpdateRelatedContact();
  const { mutate: deleteRelatedContact, isPending: isDeletingRelatedContact } = useDeleteRelatedContact();

  const handleDealRoleToggle = useCallback((role: TypeOfCrmDealsEnumDealRole) => {
    setSelectedDealRoles((prev) => (prev.includes(role) ? prev.filter((r) => r !== role) : [...prev, role]));
  }, []);

  const handleClose = useCallback(() => {
    close();
    if (!isOpen) {
      setSelectedDealRoles([]);
    }
  }, [close, isOpen, setSelectedDealRoles]);

  const handleSave = useCallback(() => {
    if (!contact) return;
    updateRelatedContact(
      {
        application,
        relatedContact: contact.id,
        data: {
          dealRoles: selectedDealRoles,
        },
      },
      {
        onSuccess: () =>
          addNotification({
            title: 'Contact updated successfully.',
            severity: 'success',
          }),
        onError: () =>
          addNotification({
            title: 'Failed to update contact.',
            severity: 'error',
          }),
      }
    );
    close();
    setSelectedDealRoles([]);
  }, [close, selectedDealRoles, updateRelatedContact, addNotification, contact, application]);

  const handleDelete = useCallback(() => {
    if (!contact) return;
    deleteRelatedContact(
      {
        application,
        relatedContact: contact.id,
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully deleted contact.', severity: 'success' });
          handleClose();
        },
        onError: () => addNotification({ title: 'Failed to delete contact', severity: 'error' }),
      }
    );
  }, [handleClose, deleteRelatedContact, addNotification, application, contact]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Related Contact'}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          disabled: selectedDealRoles.length === 0,
          loading: isUpdatingRelatedContact || isDeletingRelatedContact,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
          loading: isUpdatingRelatedContact || isDeletingRelatedContact,
        },
      }}
      tertiaryAction={{
        text: 'Remove',
        onClick: handleDelete,
        buttonProps: {
          color: 'error',
          variant: 'light',
          startIcon: <RemoveCircleOutlineOutlinedIcon />,
          loading: isUpdatingRelatedContact || isDeletingRelatedContact,
        },
      }}
      disableContentPadding
      size={BaseDrawerSizes.lg}
    >
      <Stack sx={{ height: '100%', overflow: 'auto' }}>
        {contact ? (
          <RelatedContactDetails
            contact={contact}
            selectedDealRoles={selectedDealRoles}
            onToggleDealRoles={handleDealRoleToggle}
          />
        ) : (
          <Typography color="text.secondary">No contact selected</Typography>
        )}
      </Stack>
    </BaseDrawer>
  );
};
