import { Stack } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { useMemo } from 'react';
import { AdditionalInformationKeyValue } from '../../Applications/AdditionalInformation/AdditionalInformationKeyValue.component';
import { RealEstateInformation } from '../../Applications/RealEstateInformation.component';
import { SecurityInformation } from '../../Applications/SecurityInformation.component';
import { VendorDetailsInformation } from '../../Applications/VendorDetailsInformation.component';

export const SecurityTableRowCollapse = (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  const isRealEstate = useMemo(
    () => security.parentKindId === NodifiEnumKindsPurchase.RealEstateEstablished,
    [security.parentKindId]
  );

  return (
    <Stack direction="column" spacing={2} sx={{ py: 2 }}>
      {isRealEstate ? (
        <RealEstateInformation security={security} />
      ) : (
        <>
          <SecurityInformation security={security} />
          <VendorDetailsInformation security={security} />
          <AdditionalInformationKeyValue security={security} />
        </>
      )}
    </Stack>
  );
};
