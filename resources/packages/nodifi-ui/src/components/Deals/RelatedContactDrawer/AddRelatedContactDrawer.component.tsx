import { Divider, Stack } from '@mui/material';
import {
  CrmDealsEnumRelatedContactType,
  TypeOfCrmDealsEnumDealRole,
  TypeOfCrmDealsEnumRelatedContactType,
} from '@nodifi/types';
import { ChangeEvent, useCallback, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useCreateRelatedContact, useGetRelatedContacts, useModal, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { NavigationBack } from '../../common/Navigation/NavigationBack.component';
import { RelatedContactDetails } from './RelatedContactDetails.component';
import { RelatedContactList } from './RelatedContactList.component';

export const AddRelatedContactDrawer = () => {
  const { application } = useValidatedParams('application');
  const [, close, isOpen] = useModal(Modal.AddRelatedContactDrawer);
  const [searchTerm, setSearchTerm] = useState('');
  const [contactType, setContactType] = useState<TypeOfCrmDealsEnumRelatedContactType>(
    CrmDealsEnumRelatedContactType.Individual
  );

  const [selectedContact, setSelectedContact] = useState<
    App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData | null
  >(null);

  const [selectedDealRoles, setSelectedDealRoles] = useState<TypeOfCrmDealsEnumDealRole[]>([]);
  const { addNotification } = useNotifications();

  const { data: relatedContactsData, isLoading: isLoadingRelatedContacts } = useGetRelatedContacts({
    application,
    type: contactType,
    enabled: isOpen,
    ...(!!searchTerm && { searchTerm }),
  });

  const { mutate: createRelatedContact, isPending: isPendingCreateRelatedContact } =
    useCreateRelatedContact(application);

  const handleClickContact = useCallback(
    (contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData | null) => {
      setSelectedContact(contact);
    },
    []
  );

  const handleSearch = useCallback((event: ChangeEvent<HTMLInputElement>) => {
    setSearchTerm(event.target?.value);
  }, []);

  const handleChangeContactType = useCallback((type: TypeOfCrmDealsEnumRelatedContactType) => {
    setContactType(type);
  }, []);

  const handleBackToSearch = useCallback(() => {
    setSelectedContact(null);
    setSelectedDealRoles([]);
  }, []);

  const handleReset = useCallback(() => {
    setSelectedContact(null);
    setSelectedDealRoles([]);
    setSearchTerm('');
    setContactType(CrmDealsEnumRelatedContactType.Individual);
  }, [setSelectedDealRoles, setSearchTerm, setContactType, setSelectedContact]);

  const handleClose = useCallback(() => {
    close();
    handleReset();
  }, [close, handleReset]);

  const handleDealRoleToggle = useCallback((role: TypeOfCrmDealsEnumDealRole) => {
    setSelectedDealRoles((prev) => (prev.includes(role) ? prev.filter((r) => r !== role) : [...prev, role]));
  }, []);

  const handleSave = useCallback(() => {
    createRelatedContact(
      {
        [selectedContact && 'type' in selectedContact ? 'organisationId' : 'individualId']: selectedContact?.id,
        dealRoles: selectedDealRoles,
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Contact created successfully.',
            severity: 'success',
          });
        },
        onError: () =>
          addNotification({
            title: 'Failed to create contact.',
            severity: 'error',
          }),
      }
    );

    handleClose();
  }, [createRelatedContact, selectedContact, selectedDealRoles, handleClose, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Add Related Contact'}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          disabled: selectedDealRoles.length === 0,
          loading: isPendingCreateRelatedContact,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      disableContentPadding
      size={{ xs: '100%', sm: BaseDrawerSizes.lg }}
    >
      {selectedContact ? (
        <Stack sx={{ height: '100%', overflow: 'auto' }}>
          <Stack sx={{ px: 3, pb: 3 }}>
            <NavigationBack label={'Search'} onClick={handleBackToSearch} />
          </Stack>
          <Divider />
          <RelatedContactDetails
            contact={selectedContact}
            selectedDealRoles={selectedDealRoles}
            onToggleDealRoles={handleDealRoleToggle}
            isOrganisation={contactType === CrmDealsEnumRelatedContactType.Organisation}
          />
        </Stack>
      ) : (
        <RelatedContactList
          searchTerm={searchTerm}
          contactType={contactType}
          contacts={relatedContactsData?.data || []}
          isLoading={isLoadingRelatedContacts}
          onChangeSearch={handleSearch}
          onChangeContactType={handleChangeContactType}
          onSelect={(value) => handleClickContact(value)}
        />
      )}
    </BaseDrawer>
  );
};
