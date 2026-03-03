import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsEntityType, TypeOfCrmEnumsEntityType, TypeOfNodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import {
  useAddRelationship,
  useGetApplicableIndividualsInfinite,
  useGetApplicableOrganisationsInfinite,
  useValidatedParams,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructureNodeData } from '../../types';
import { AddEntityDrawer } from './AddEntityDrawer.component';

type CrmAddEntityDrawerContainerProps = {
  open: boolean;
  nodeData: EntityStructureNodeData;
  title?: string;
  type?: TypeOfCrmEnumsEntityType;
  kind?: TypeOfNodifiEnumKindsPart;
  onClose: () => void;
};

export const CrmAddEntityDrawerContainer = ({
  open,
  title,
  type,
  onClose,
  nodeData,
  kind,
}: CrmAddEntityDrawerContainerProps) => {
  const { organisation } = useValidatedParams('organisation');
  const notifications = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});

  const {
    items: applicableOrganisations,
    isPending: isLoadingOrganisations,
    fetchNextPage: fetchNextPageOrganisations,
    hasNextPage: hasNextPageOrganisations,
    isFetchingNextPage: isFetchingNextPageOrganisations,
  } = useGetApplicableOrganisationsInfinite(
    organisation,
    {
      abn: filters.abn,
      acn: filters.acn,
      entityName: filters.entityName,
      entityType: filters.entityType,
      trustType: filters.trustType,
    },
    open && type === CrmEnumsEntityType.Organisation,
    50
  );

  const {
    items: applicableIndividuals,
    isPending: isLoadingIndividuals,
    fetchNextPage: fetchNextPageIndividuals,
    hasNextPage: hasNextPageIndividuals,
    isFetchingNextPage: isFetchingNextPageIndividuals,
  } = useGetApplicableIndividualsInfinite(
    organisation,
    { firstName: filters.firstName, lastName: filters.lastName, phone: filters.phone, email: filters.email },
    open && type === CrmEnumsEntityType.Individual,
    50
  );

  const addRelationship = useAddRelationship();

  const contacts = useMemo(
    () => (type === CrmEnumsEntityType.Organisation ? applicableOrganisations : applicableIndividuals),
    [type, applicableOrganisations, applicableIndividuals]
  );

  const isLoading = type === CrmEnumsEntityType.Organisation ? isLoadingOrganisations : isLoadingIndividuals;

  const fetchNextPage =
    type === CrmEnumsEntityType.Organisation ? fetchNextPageOrganisations : fetchNextPageIndividuals;

  const hasNextPage = type === CrmEnumsEntityType.Organisation ? hasNextPageOrganisations : hasNextPageIndividuals;

  const isFetchingNextPage =
    type === CrmEnumsEntityType.Organisation ? isFetchingNextPageOrganisations : isFetchingNextPageIndividuals;

  const handleSearchChange = useCallback((searchFilters: GetApplicableEntitySchemaType) => {
    setFilters(searchFilters);
  }, []);

  const handleLinkExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      if (!nodeData?.nodeId || !kind) {
        notifications.addNotification({ title: 'Missing part or kind id', severity: 'error' });
        return;
      }
      addRelationship.mutate(
        {
          organisation,
          data: {
            organisationId: type === CrmEnumsEntityType.Organisation ? contact.id : undefined,
            individualId: type === CrmEnumsEntityType.Individual ? contact.id : undefined,
            parentId: nodeData.nodeId,
            kind,
          },
        },
        {
          onSuccess: () => onClose(),
          onError: () => notifications.addNotification({ title: 'Error adding relationship', severity: 'error' }),
        }
      );
    },
    [nodeData?.nodeId, kind, addRelationship, organisation, type, onClose, notifications]
  );

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) =>
      type === CrmEnumsEntityType.Organisation
        ? organisationsPaths.organisations.organisation.home.href(contact.id)
        : individualsPaths.individuals.individual.home.href(contact.id),
    [type]
  );

  return (
    <AddEntityDrawer
      open={open}
      title={title}
      type={type}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleLinkExisting}
      contacts={contacts}
      isLoading={isLoading}
      fetchNextPage={fetchNextPage}
      hasNextPage={hasNextPage}
      isFetchingNextPage={isFetchingNextPage}
      isMutating={addRelationship.isPending}
      getEntityHref={getEntityHref}
    />
  );
};
