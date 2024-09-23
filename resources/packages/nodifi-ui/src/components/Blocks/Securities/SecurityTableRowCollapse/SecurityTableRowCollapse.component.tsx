import { AdditionalInformationKeyValue, SecurityInformation, VendorDetailsInformation } from '@/components';
import { Stack } from '@mui/material';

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
