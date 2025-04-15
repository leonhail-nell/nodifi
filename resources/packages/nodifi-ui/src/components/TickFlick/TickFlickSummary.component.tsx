import { Stack, Typography } from '@mui/material';
import { TickFlickCustomerDetailsFormSchemaType } from '../../schemas';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const TickFlickSummary = ({ customerDetails }: { customerDetails: TickFlickCustomerDetailsFormSchemaType }) => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Referral Summary</Typography>
      <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <KeyValue keyText={'Full Name'} valueText={`${customerDetails.firstName} ${customerDetails.lastName}`} />
        <KeyValue keyText={'Email'} valueText={customerDetails.email} />
        <KeyValue keyText={'Loan Type'} valueText={'data is in the first step'} /> {/* todo */}
        <KeyValue keyText={'Mobile Number'} valueText={customerDetails.mobileNumber} />
      </LayoutGrid>
    </Stack>
  );
};
