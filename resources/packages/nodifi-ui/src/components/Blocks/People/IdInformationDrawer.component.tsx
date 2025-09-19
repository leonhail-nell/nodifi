import { Stack, Typography } from '@mui/material';
import { ApplicationFormsEnumsIdInformationType, TypeOfApplicationFormsEnumsIdInformationType } from '@nodifi/types';
import { useCallback } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { ItemSelector, ItemSelectorItem } from '../../common/ItemSelector.component';
import { DriversLicenceIdInformation } from './DriversLicenceIdInformation.component';
import { MedicareIdInformation } from './MedicareIdInformation.component';
import { PassportIdInformation } from './PassportIdInformation.component';
import { ProofOfAgeIdInformation } from './ProofOfAgeIdInformation.component';

const IdFormMapper = ({ idType }: { idType: TypeOfApplicationFormsEnumsIdInformationType | null }) => {
  switch (idType) {
    case ApplicationFormsEnumsIdInformationType.DriversLicence:
      return <DriversLicenceIdInformation breakPoints={{ xs: 12 }} />;
    case ApplicationFormsEnumsIdInformationType.Medicare:
      return <MedicareIdInformation breakPoints={{ xs: 12 }} />;
    case ApplicationFormsEnumsIdInformationType.Passport:
      return <PassportIdInformation breakPoints={{ xs: 12 }} />;
    default:
      return <ProofOfAgeIdInformation breakPoints={{ xs: 12 }} />;
  }
};

interface IdInformationDrawerProps {
  isEditing: boolean;
  selectedIdType: TypeOfApplicationFormsEnumsIdInformationType | null;
  idTypeSelections: ItemSelectorItem<TypeOfApplicationFormsEnumsIdInformationType>[];
  onTypeSelection: (type: TypeOfApplicationFormsEnumsIdInformationType) => void;
  onSave: () => void;
  onDelete: () => void;
  handleClose: () => void;
}

export const IdInformationDrawer = ({
  isEditing,
  selectedIdType,
  idTypeSelections,
  onTypeSelection,
  onSave,
  onDelete,
  handleClose,
}: IdInformationDrawerProps) => {
  const [, , isOpen] = useModal(Modal.IdInformationDrawer);

  const handleSave = useCallback(() => {
    if (!selectedIdType) {
      return;
    }
    onSave();
  }, [selectedIdType, onSave]);

  const handleDelete = useCallback(() => {
    if (!selectedIdType && !isEditing) {
      return;
    }
    onDelete();
  }, [selectedIdType, onDelete, isEditing]);

  return (
    <BaseDrawer
      title={isEditing ? 'Edit Identification' : 'Add Identification'}
      open={isOpen}
      onClose={handleClose}
      disableContentPadding={!selectedIdType}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      tertiaryAction={
        isEditing
          ? {
              text: 'Delete',
              buttonProps: { variant: 'text', color: 'error' },
              onClick: handleDelete,
            }
          : undefined
      }
      slotProps={{ paper: { sx: { maxWidth: '460px', overflow: 'hidden', width: '100%' } } }}
    >
      {selectedIdType ? (
        <IdFormMapper idType={selectedIdType} />
      ) : (
        <Stack spacing={2}>
          <Typography color={'textSecondary'} paddingX={{ xs: 2, md: 3 }}>
            Select a document type to add.
          </Typography>
          <ItemSelector
            items={idTypeSelections}
            onClick={(type: ItemSelectorItem<TypeOfApplicationFormsEnumsIdInformationType>) =>
              onTypeSelection(type.value)
            }
          />
        </Stack>
      )}
    </BaseDrawer>
  );
};
