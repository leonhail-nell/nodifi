import { BaseDrawer, EntitySearch } from '@/components';
import { Modal } from '@/constants';
import { useChangePrimaryBorrower, useCommercialEntities, useModal } from '@/hooks';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';

export const EntitySearchDrawer = () => {
  const { application } = useParams();
  const { data: existingEntities } = useCommercialEntities(application);
  const changePrimaryBorrower = useChangePrimaryBorrower(application);
  const [, close, isOpen] = useModal(Modal.ExistingEntitiesDrawer);

  const changeSelectedEntities = useCallback(
    (selectedEntity: App.ApplicationForms.Data.Responses.BusinessData) => {
      changePrimaryBorrower.mutate(selectedEntity.id, { onSuccess: () => close() });
    },
    [changePrimaryBorrower, close]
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
