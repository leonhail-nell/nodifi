import { BaseDrawer, EntitySearch } from '@/components';
import { Modal } from '@/constants';
import { useChangePrimaryEntity, useCommercialEntities, useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';

export const EntitySearchDrawer = () => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { data: existingEntities } = useCommercialEntities(application);
  const changePrimaryEntity = useChangePrimaryEntity();
  const [, close, isOpen] = useModal(Modal.ExistingEntitiesDrawer);

  const changeSelectedEntities = useCallback(
    (selectedEntity: App.ApplicationForms.Data.Responses.BusinessData) => {
      if (!selectedEntity.id || !application) {
        return addNotification({
          title: 'Application ID or Entity ID not found',
          severity: 'error',
        });
      }

      changePrimaryEntity.mutate(
        {
          id: selectedEntity.id,
          application,
        },
        { onSuccess: () => close() }
      );
    },
    [addNotification, application, changePrimaryEntity, close]
  );

  return (
    <BaseDrawer
      data-testid={'entity-search-drawer'}
      open={isOpen}
      title={'Select Existing Entity'}
      onClose={() => close()}
      primaryAction={{
        text: 'Cancel',
        buttonProps: {
          variant: 'light',
        },
        onClick: () => close(),
      }}
      disableContentPadding
    >
      <EntitySearch entities={existingEntities} onClick={changeSelectedEntities} />
    </BaseDrawer>
  );
};
