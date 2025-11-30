import { useCallback } from 'react';
import { useParams } from 'react-router';
import { Modal } from '../../../../constants';
import { useChangePrimaryEntity, useCommercialEntities, useModal } from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { EntitySearch } from './EntitySearch.component';

export const EntitySearchDrawer = ({ onSuccess }: { onSuccess?: () => void }) => {
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const { data: existingEntities } = useCommercialEntities(application);
  const changePrimaryEntity = useChangePrimaryEntity();
  const [, close, isOpen] = useModal(Modal.ExistingEntitiesDrawer);

  const changeSelectedEntities = useCallback(
    (selectedEntity: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData) => {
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
        {
          onSuccess: () => {
            close();
            onSuccess?.();
          },
        }
      );
    },
    [addNotification, application, changePrimaryEntity, close, onSuccess]
  );

  return (
    <BaseDrawer
      data-testid={'entity-search-drawer'}
      open={isOpen}
      title={'Change Primary Entity'}
      onClose={() => close()}
      primaryAction={{
        text: 'Cancel',
        buttonProps: {
          variant: 'light',
          loading: changePrimaryEntity.isLoading,
        },
        onClick: () => close(),
      }}
      disableContentPadding
    >
      <EntitySearch entities={existingEntities} onClick={changeSelectedEntities} />
    </BaseDrawer>
  );
};
