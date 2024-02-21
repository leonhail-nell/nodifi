import { BaseDrawer, EntitySearch } from '@/components';
import { Modal } from '@/constants';
import { useEntities, useModal } from '@/hooks';
import { useParams } from 'react-router-dom';

export interface EntitySearchDrawerProps {
  selectExistingEntity: (business: App.Data.Applications.BusinessData) => void;
}

export const EntitySearchDrawer = ({ selectExistingEntity }: EntitySearchDrawerProps) => {
  const { application } = useParams();
  const { data: existingEntities } = useEntities(application);
  const [, close, isOpen] = useModal(Modal.ExistingEntitiesDrawer);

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
      <EntitySearch entities={existingEntities} onClick={selectExistingEntity} />
    </BaseDrawer>
  );
};
