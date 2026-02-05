import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { CrmEnumsEntityType, CrmEnumsRelationshipType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { getServerError } from '@nodifi/utils';
import { ChangeEvent, useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useParams } from 'react-router';
import { BaseDrawerSizes, Modal } from '../../../constants';
import {
  useAddIndividualToIndividualRelationship,
  useAddIndividualToOrganisationRelationship,
  useAddOrganisationToIndividualRelationship,
  useAddOrganisationToOrganisationRelationship,
  useGetApplicableIndividualRelationships,
  useGetApplicableOrganisationRelationships,
  useGetIndividual,
  useGetOrganisation,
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
  const { organisation, individual } = useParams();
  const isOrganisationContext = useMemo(() => !!organisation, [organisation]);
  const entityId = useMemo(() => organisation ?? individual, [individual, organisation]);

  const [, close, isOpen] = useModal(Modal.AddConnectionDrawer);
  const { addNotification } = useNotifications();

  const [searchTerm, setSearchTerm] = useState('');
  const [entityType, setEntityType] = useState<TypeOfCrmEnumsEntityType | null>(null);
  const [selectedConnection, setSelectedConnection] =
    useState<App.Crm.Organisations.Data.Responses.ApplicableRelationshipData | null>(null);

  const { data: orgData } = useGetOrganisation(organisation);
  const { data: indData } = useGetIndividual(individual);

  const currentEntityName = useMemo(
    () => orgData?.displayName ?? indData?.fullname ?? '',
    [indData?.fullname, orgData?.displayName]
  );

  const organisationApplicable = useGetApplicableOrganisationRelationships(organisation, searchTerm, entityType);
  const individualApplicable = useGetApplicableIndividualRelationships(individual, searchTerm, entityType);

  const applicableRelationships = useMemo(
    () => (isOrganisationContext ? organisationApplicable : individualApplicable),
    [individualApplicable, isOrganisationContext, organisationApplicable]
  );

  const isOrganisationRelationshipData = (
    data: AddIndividualRelationshipSchemaType | AddOrganisationRelationshipSchemaType
  ): data is AddOrganisationRelationshipSchemaType => {
    return 'organisationId' in data;
  };

  const {
    items: connections,
    isLoading: isLoadingApplicable,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = applicableRelationships;

  const { mutate: addIndToOrg, isPending: indToOrgPending } = useAddIndividualToOrganisationRelationship();
  const { mutate: addOrgToOrg, isPending: orgToOrgPending } = useAddOrganisationToOrganisationRelationship();
  const { mutate: addIndToInd, isPending: indToIndPending } = useAddIndividualToIndividualRelationship();
  const { mutate: addOrgToInd, isPending: orgToIndPending } = useAddOrganisationToIndividualRelationship();

  const isMutating = useMemo(
    () => indToOrgPending || orgToOrgPending || indToIndPending || orgToIndPending,
    [indToIndPending, indToOrgPending, orgToIndPending, orgToOrgPending]
  );

  const isSelectedOrganisation = useMemo(
    () => selectedConnection?.entityType === CrmEnumsEntityType.Organisation,
    [selectedConnection]
  );

  const methods = useForm<AddIndividualRelationshipSchemaType | AddOrganisationRelationshipSchemaType>({
    resolver: (values, context, options) => {
      const schema = isSelectedOrganisation ? addOrganisationRelationshipSchema : addIndividualRelationshipSchema;
      return zodResolver(schema)(values, context, options);
    },
  });

  const { handleSubmit, control, reset } = methods;

  const [relationshipType, keyIndividualIds, throughOrganisationId] = useWatch({
    control,
    name: ['relationshipType', 'keyIndividualIds', 'throughOrganisationId'],
  });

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
  }, [close, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        const onSuccess = () => {
          addNotification({ title: 'Relationship added', severity: 'success' });
          handleClose();
        };
        const onError = (error: unknown) => {
          addNotification({ title: getServerError(error), severity: 'error' });
        };

        if (isOrganisationRelationshipData(data)) {
          if (isOrganisationContext) {
            addOrgToOrg({ organisation: entityId!, data }, { onSuccess, onError });
            return;
          }

          addOrgToInd({ individual: entityId!, data }, { onSuccess, onError });
          return;
        }

        if (isOrganisationContext) {
          addIndToOrg({ organisation: entityId!, data }, { onSuccess, onError });
          return;
        }

        addIndToInd({ individual: entityId!, data }, { onSuccess, onError });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [
    handleSubmit,
    isOrganisationContext,
    addIndToInd,
    entityId,
    addNotification,
    handleClose,
    addOrgToInd,
    addOrgToOrg,
    addIndToOrg,
  ]);

  const disableSaveButton = useMemo(() => {
    return (
      !selectedConnection ||
      isMutating ||
      !relationshipType ||
      (selectedConnection.entityType === CrmEnumsEntityType.Organisation &&
        relationshipType === CrmEnumsRelationshipType.RelatedEntity &&
        !!selectedConnection.applicableIndividuals.length &&
        !keyIndividualIds) ||
      (selectedConnection.entityType === CrmEnumsEntityType.Individual &&
        relationshipType === CrmEnumsRelationshipType.ProfessionalContact &&
        !!selectedConnection.applicableOrganisations.length &&
        !throughOrganisationId)
    );
  }, [selectedConnection, isMutating, relationshipType, keyIndividualIds, throughOrganisationId]);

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
            <SelectConnection
              connection={selectedConnection}
              currentEntityName={currentEntityName}
              isOrganisationContext={isOrganisationContext}
            />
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
