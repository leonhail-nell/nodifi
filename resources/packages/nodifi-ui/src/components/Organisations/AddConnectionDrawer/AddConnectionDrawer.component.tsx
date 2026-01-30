import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { CrmEnumsEntityType, CrmEnumsRelationshipType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { getServerError } from '@nodifi/utils';
import { ChangeEvent, useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../constants';
import {
  useAddIndividualRelationship,
  useAddOrganisationRelationship,
  useGetApplicableRelationships,
  useModal,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import {
  AddIndividualRelationshipSchemaType,
  AddOrganisationRelationshipSchemaType,
  addIndividualRelationshipSchema,
  addOrganisationRelationshipSchema,
} from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { NavigationBack } from '../../common/Navigation/NavigationBack.component';
import { ConnectionList } from './ConnectionList.component';
import { SelectConnection } from './SelectedConnection.component';

export const AddConnectionDrawer = () => {
  const { organisation } = useParams();
  const [, close, isOpen] = useModal(Modal.AddConnectionDrawer);
  const [searchTerm, setSearchTerm] = useState('');
  const [entityType, setEntityType] = useState<TypeOfCrmEnumsEntityType | null>(null);
  const [selectedConnection, setSelectedConnection] =
    useState<App.Crm.Organisations.Data.Responses.ApplicableRelationshipData | null>(null);

  const notifications = useNotifications();
  const addIndividual = useAddIndividualRelationship();
  const addOrganisation = useAddOrganisationRelationship();

  const isOrganisation = useMemo(
    () => selectedConnection?.entityType === CrmEnumsEntityType.Organisation,
    [selectedConnection]
  );

  const methods = useForm<AddIndividualRelationshipSchemaType | AddOrganisationRelationshipSchemaType>({
    resolver: (values, context, options) => {
      const schema = isOrganisation ? addOrganisationRelationshipSchema : addIndividualRelationshipSchema;
      return zodResolver(schema)(values, context, options);
    },
  });

  const { handleSubmit, watch, reset } = methods;

  const relationshipType = watch('relationshipType');
  const keyIndividualIds = watch('keyIndividualIds');
  const throughOrganisationId = watch('throughOrganisationId');

  const {
    items: connections,
    isLoading: isLoadingApplicable,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetApplicableRelationships(organisation, searchTerm, entityType);

  const handleSearch = useCallback((event: ChangeEvent<HTMLInputElement>) => {
    setSearchTerm(event.target.value);
  }, []);

  const handleChangeEntityType = useCallback((type: TypeOfCrmEnumsEntityType | null) => {
    setEntityType(type);
  }, []);

  const handleSelectConnection = (connection: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData) => {
    setSelectedConnection(connection);
  };

  const handleBackToSearch = () => {
    setSelectedConnection(null);
    reset();
  };

  const handleClose = useCallback(() => {
    setSearchTerm('');
    setEntityType(null);
    setSelectedConnection(null);
    reset();
    close();
  }, [close, reset, setSearchTerm, setEntityType, setSelectedConnection]);

  const handleSave = useCallback(() => {
    if (!organisation) {
      notifications.addNotification({ title: 'Error adding relationship', severity: 'error' });
      return;
    }
    handleSubmit(
      (data) => {
        if (isOrganisation) {
          addOrganisation.mutate(
            { organisation, data: data as AddOrganisationRelationshipSchemaType },
            {
              onSuccess: () => {
                notifications.addNotification({ title: 'Relationship added', severity: 'success' });
                handleClose();
              },
              onError: (error) => notifications.addNotification({ title: getServerError(error), severity: 'error' }),
            }
          );
        } else {
          addIndividual.mutate(
            { organisation, data: data as AddIndividualRelationshipSchemaType },
            {
              onSuccess: () => {
                notifications.addNotification({ title: 'Relationship added', severity: 'success' });
                handleClose();
              },
              onError: (error) => notifications.addNotification({ title: getServerError(error), severity: 'error' }),
            }
          );
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [organisation, isOrganisation, addOrganisation, addIndividual, notifications, handleClose, handleSubmit]);

  const disableSaveButton = useMemo(() => {
    return (
      !selectedConnection ||
      addOrganisation.isPending ||
      addIndividual.isPending ||
      !relationshipType ||
      (selectedConnection.entityType === CrmEnumsEntityType.Organisation &&
        relationshipType === CrmEnumsRelationshipType.RelatedEntity &&
        !!selectedConnection.applicableIndividuals.length &&
        !keyIndividualIds) ||
      (selectedConnection.entityType === CrmEnumsEntityType.Individual &&
        !!selectedConnection.applicableOrganisations.length &&
        !throughOrganisationId)
    );
  }, [
    selectedConnection,
    keyIndividualIds,
    throughOrganisationId,
    addOrganisation.isPending,
    addIndividual.isPending,
    relationshipType,
  ]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Add Connection'}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          disabled: disableSaveButton,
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
      size={BaseDrawerSizes.lg}
    >
      <FormProvider {...methods}>
        {selectedConnection ? (
          <Stack sx={{ height: '100%', overflow: 'auto' }}>
            <Stack sx={{ px: 3, pb: 3 }}>
              <NavigationBack label={'Search'} onClick={handleBackToSearch} />
            </Stack>
            <Divider />
            <SelectConnection connection={selectedConnection} />
          </Stack>
        ) : (
          <ConnectionList
            searchTerm={searchTerm}
            entityType={entityType}
            connections={connections}
            isLoading={isLoadingApplicable}
            fetchNextPage={fetchNextPage}
            hasNextPage={hasNextPage}
            isFetchingNextPage={isFetchingNextPage}
            onChangeSearch={handleSearch}
            onChangeEntityType={handleChangeEntityType}
            onSelect={handleSelectConnection}
          />
        )}
      </FormProvider>
    </BaseDrawer>
  );
};
