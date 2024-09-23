import {
  AdditionalInformation,
  PurchasePrice,
  SecuritiesEditFormProps,
  SecurityDetails,
  VendorDetails,
} from '@/components';
import { Stack } from '@mui/material';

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
