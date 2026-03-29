import { Stack } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { useMemo } from 'react';
import { AdditionalInformation } from '../Blocks/Securities/AdditionalInformation.component';
import { PurchasePrice } from '../Blocks/Securities/PurchasePrice.component';
import { RealEstateAssetForm } from '../Blocks/Securities/RealEstateAssetForm.component';
import { SecurityDetails } from '../Blocks/Securities/SecurityDetails.component';
import { VendorDetails } from '../Blocks/Securities/VendorDetails.component';

interface SecuritiesEditFormProps {
  kindId?: string;
  parentKindId?: string;
}

export const SecuritiesEditForm = ({ kindId, parentKindId }: SecuritiesEditFormProps) => {
  const isRealEstateAsset = useMemo(
    () => parentKindId === NodifiEnumKindsPurchase.RealEstateEstablished,
    [parentKindId]
  );

  if (isRealEstateAsset) {
    return <RealEstateAssetForm />;
  }

  return (
    <Stack spacing={2}>
      <VendorDetails />
      <SecurityDetails kind={kindId} />
      <PurchasePrice />
      <AdditionalInformation parentKindId={parentKindId} kindId={kindId} />
    </Stack>
  );
};
