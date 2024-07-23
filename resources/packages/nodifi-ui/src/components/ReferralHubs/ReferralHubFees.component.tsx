import { LayoutGrid } from '@/components';
import { Divider, Stack, Typography } from '@mui/material';

const isFlatFeeData = (
  fee:
    | App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData
    | App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData
): fee is App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData => {
  return 'feePaid' in fee;
};

export const ReferralHubFees = ({ fees }: { fees?: App.ReferralHubs.Data.ReferralFees.ReferralFeeData[] }) => {
  return (
    <LayoutGrid spacing={4} breakPoints={{ xs: 12, sm: 6, xl: 4 }} width={'100%'}>
      {fees?.map((fee) => (
        <Stack spacing={1}>
          <Typography variant={'h6'}>{fee.loanType}</Typography>
          <Divider />

          {fee.feeType === 'flat-fee' && (
            <Typography color={'text.secondary'} sx={{ fontWeight: 400 }}>
              Tiered fee based on Net Amount Financed
            </Typography>
          )}

          <Stack spacing={1}>
            {fee.fees.map((tier) =>
              isFlatFeeData(tier) ? (
                <LayoutGrid breakPoints={{ xs: 6 }} spacing={4} width={'100%'}>
                  <Typography variant={'body2'}>
                    {tier.minimumNaf.currency} - {tier.maximumNaf?.currency}
                  </Typography>
                  <Typography variant={'body2'} sx={{ fontWeight: 400 }}>
                    {tier.feePaid.currency}
                  </Typography>
                </LayoutGrid>
              ) : (
                <LayoutGrid breakPoints={{ xs: 6 }}>
                  <Typography variant={'body2'}>
                    {tier.amount}% of upfront revenue {tier.maximum && `up to ${tier.maximum.currency}`}
                  </Typography>
                </LayoutGrid>
              )
            )}
          </Stack>
        </Stack>
      ))}
    </LayoutGrid>
  );
};
