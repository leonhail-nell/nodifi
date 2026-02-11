import { EnumsOwnableEntities, TypeOfEnumsOwnableEntities } from '@nodifi/types';
import { ReactNode, useCallback, useMemo } from 'react';
import {
  useApplication,
  useChangeApplicationOwner,
  useChangeGroupOwner,
  useChangeIndividualOwner,
  useChangeOrganisationOwner,
  useGetAvailableOwners,
  useGetAvailableOwnersForCrmEntities,
  useGetGroup,
  useGetIndividual,
  useGetOrganisation,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { AssignedTo } from './AssignedTo.component';

export const AssignedToEntity = ({
  entityId,
  entityType,
}: {
  entityId: string;
  entityType: TypeOfEnumsOwnableEntities;
}): ReactNode => {
  const { addNotification } = useNotifications();
  const isApplication = entityType === EnumsOwnableEntities.Applications;

  // Application hooks
  const { data: availableApplicationOwners } = useGetAvailableOwners({
    application: entityId,
    enabled: isApplication,
  });
  const { data: applicationData } = useApplication(entityId, { enabled: isApplication });
  const { mutate: changeApplicationOwner } = useChangeApplicationOwner();

  // CRM entity hooks
  const { data: availableCrmOwners } = useGetAvailableOwnersForCrmEntities({ enabled: !isApplication });
  const { data: individualData } = useGetIndividual(entityId, entityType === EnumsOwnableEntities.Individuals);
  const { data: organisationData } = useGetOrganisation(entityId, entityType === EnumsOwnableEntities.Organisations);
  const { data: groupData } = useGetGroup(entityId, entityType === EnumsOwnableEntities.Collections);
  const { mutate: changeIndividualOwner } = useChangeIndividualOwner();
  const { mutate: changeOrganisationOwner } = useChangeOrganisationOwner();
  const { mutate: changeGroupOwner } = useChangeGroupOwner();

  const assignees = useMemo(() => {
    if (isApplication) {
      return availableApplicationOwners?.data ?? [];
    }
    return availableCrmOwners?.data ?? [];
  }, [isApplication, availableApplicationOwners, availableCrmOwners]);

  const canUpdateAssignee = useMemo(() => {
    if (isApplication) {
      return !!applicationData?.applicationUserContext?.canUpdateApplicationOwner;
    }
    return true;
  }, [isApplication, applicationData?.applicationUserContext?.canUpdateApplicationOwner]);

  const currentAssignee = useMemo(() => {
    if (entityType === EnumsOwnableEntities.Applications) {
      if (!applicationData?.ownerName) return {};
      return {
        firstName: applicationData.ownerFirstName ?? undefined,
        lastName: applicationData.ownerLastName ?? undefined,
        name: applicationData.ownerName,
      };
    }

    const owner = (() => {
      switch (entityType) {
        case EnumsOwnableEntities.Individuals:
          return individualData?.owner;
        case EnumsOwnableEntities.Organisations:
          return organisationData?.owner;
        case EnumsOwnableEntities.Collections:
          return groupData?.owner;
      }
    })();

    if (!owner?.name) return {};

    return {
      firstName: owner.firstName ?? undefined,
      lastName: owner.lastName ?? undefined,
      name: owner.name,
    };
  }, [entityType, applicationData, individualData, organisationData, groupData]);

  const handleAssign = useCallback(
    (assignee: App.Data.UserListData) => {
      const onSuccess = () => {
        addNotification({
          title: 'Changes have been saved.',
          severity: 'success',
        });
      };

      const onError = () => {
        addNotification({
          title: 'Error updating owner.',
          severity: 'error',
        });
      };

      switch (entityType) {
        case EnumsOwnableEntities.Applications:
          changeApplicationOwner({ application: entityId, data: { assignTo: assignee.id } }, { onSuccess, onError });
          break;
        case EnumsOwnableEntities.Individuals:
          changeIndividualOwner({ individualId: entityId, newOwnerId: assignee.id }, { onSuccess, onError });
          break;
        case EnumsOwnableEntities.Organisations:
          changeOrganisationOwner({ organisationId: entityId, newOwnerId: assignee.id }, { onSuccess, onError });
          break;
        case EnumsOwnableEntities.Collections:
          changeGroupOwner({ collectionId: entityId, newOwnerId: assignee.id }, { onSuccess, onError });
          break;
      }
    },
    [
      entityType,
      entityId,
      changeApplicationOwner,
      changeIndividualOwner,
      changeOrganisationOwner,
      changeGroupOwner,
      addNotification,
    ]
  );

  return (
    <AssignedTo
      currentAssignee={currentAssignee}
      canUpdateAssignee={canUpdateAssignee}
      assignees={assignees}
      onAssign={handleAssign}
    />
  );
};
