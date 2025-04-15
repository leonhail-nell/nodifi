import { Stack } from '@mui/material';
import { AdditionalInformationKeyValue } from '../../Applications/AdditionalInformation/AdditionalInformationKeyValue.component';
import { SecurityInformation } from '../../Applications/SecurityInformation.component';
import { VendorDetailsInformation } from '../../Applications/VendorDetailsInformation.component';

export const SecurityTableRowCollapse = (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <Stack direction="column" spacing={2} sx={{ py: 2 }}>
      <SecurityInformation security={security} />
      <VendorDetailsInformation security={security} />
      <AdditionalInformationKeyValue security={security} />
    </Stack>
  );
};
