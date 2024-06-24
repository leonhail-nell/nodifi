import { AssetInformationForm, BaseDrawer, EditAssetDetailsDrawerProps } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/schemas';
import { Box, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const EditAssetInformationDrawer = ({ onSave }: EditAssetDetailsDrawerProps) => {
  const [, closeEditAssetInformation, editAssetInformationIsOpen] = useModal(Modal.QuoteResultsEditAssetInformation);
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  return (
    <BaseDrawer
      title={'Edit Asset Information'}
      open={editAssetInformationIsOpen}
      onClose={closeEditAssetInformation}
      primaryAction={{
        text: 'Save',
        onClick: () => {
          onSave(getValues());
          closeEditAssetInformation();
        },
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
