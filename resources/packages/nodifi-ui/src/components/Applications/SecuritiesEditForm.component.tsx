import { Stack } from '@mui/material';
import { AdditionalInformation } from '../Blocks/Securities/AdditionalInformation.component';
import { PurchasePrice } from '../Blocks/Securities/PurchasePrice.component';
import { SecurityDetails } from '../Blocks/Securities/SecurityDetails.component';
import { VendorDetails } from '../Blocks/Securities/VendorDetails.component';

interface SecuritiesEditFormProps {
  kindId?: string;
  parentKindId?: string;
}

export const SecuritiesEditForm = ({ kindId, parentKindId }: SecuritiesEditFormProps) => {
  return (
    <Stack spacing={2}>
      <VendorDetails />
      <SecurityDetails kind={kindId} />
      <PurchasePrice />
      <AdditionalInformation parentKindId={parentKindId} kindId={kindId} />
    </Stack>
  );
};
