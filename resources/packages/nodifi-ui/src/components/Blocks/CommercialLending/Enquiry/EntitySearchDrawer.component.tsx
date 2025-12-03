import { ApplicationFormsEnquiryEnumsCommercialEntityType } from '@nodifi/types';
import { useCallback } from 'react';
import { Modal } from '../../../../constants';
import {
  useChangePrimaryEntity,
  useChangePrimaryIndividual,
  useCommercialEntities,
  useModal,
  useValidatedParams,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { EntitySearch } from './EntitySearch.component';

export const EntitySearchDrawer = ({ onSuccess }: { onSuccess?: () => void }) => {
  const { application } = useValidatedParams(['application']);
  const { addNotification } = useNotifications();
  const { data: existingEntities } = useCommercialEntities(application);
  const { mutate: changePrimaryEntity, isPending: isChangingPrimaryEntity } = useChangePrimaryEntity();
  const { mutate: changePrimaryIndividual, isPending: isChangingPrimaryIndividual } = useChangePrimaryIndividual();
  const [, close, isOpen] = useModal(Modal.ExistingEntitiesDrawer);

  const changeSelectedEntities = useCallback(
    (selectedEntity: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData) => {
      if (!selectedEntity.id) {
        return addNotification({
          title: 'Entity ID not found',
          severity: 'error',
        });
      }

      if (
        selectedEntity.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Individual ||
        selectedEntity.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.SoleTrader
      ) {
        changePrimaryIndividual(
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
        return;
      }

      changePrimaryEntity(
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
    [addNotification, application, changePrimaryEntity, changePrimaryIndividual, close, onSuccess]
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
          loading: isChangingPrimaryEntity || isChangingPrimaryIndividual,
        },
        onClick: () => close(),
      }}
      disableContentPadding
    >
      <EntitySearch entities={existingEntities} onClick={changeSelectedEntities} />
    </BaseDrawer>
  );
};
