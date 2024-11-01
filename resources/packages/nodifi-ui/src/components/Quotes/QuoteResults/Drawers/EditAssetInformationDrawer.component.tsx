import { AssetInformationForm, BaseDrawer, EditAssetDetailsDrawerProps } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/schemas';
import { Box, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';

export const EditAssetInformationDrawer = ({ onSave }: EditAssetDetailsDrawerProps) => {
  const [, closeEditAssetInformation, editAssetInformationIsOpen] = useModal(Modal.QuoteResultsEditAssetInformation);
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  const handleSave = useCallback(() => {
    onSave(structuredClone(getValues()));
  }, [getValues, onSave]);

  return (
    <BaseDrawer
      title={'Edit Asset Information'}
      open={editAssetInformationIsOpen}
      onClose={closeEditAssetInformation}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: closeEditAssetInformation,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Box marginBottom={3}>
        <Typography variant={'body1'}>Describe the asset.</Typography>
      </Box>
      <AssetInformationForm />
    </BaseDrawer>
  );
};
