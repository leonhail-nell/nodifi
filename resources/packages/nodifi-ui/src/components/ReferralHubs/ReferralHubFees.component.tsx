import { LayoutGrid, LayoutGridItem } from '@/components';
import { formatCurrency } from '@/utils';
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
                <LayoutGrid spacing={4} width={'100%'}>
                  <LayoutGridItem breakPoints={{ xs: 7 }}>
                    <Typography variant={'body2'}>
                      {formatCurrency(tier.minimumNaf?.value, 0)}
                      {tier.maximumNaf?.value ? ` - ${formatCurrency(tier.maximumNaf?.value, 0)}` : '+'}
                    </Typography>
                  </LayoutGridItem>
                  <LayoutGridItem breakPoints={{ xs: 5 }}>
                    <Typography variant={'body2'} sx={{ fontWeight: 400 }}>
                      {formatCurrency(tier.feePaid?.value, 0)}
                    </Typography>
                  </LayoutGridItem>
                </LayoutGrid>
              ) : (
                <LayoutGrid breakPoints={{ xs: 6 }}>
                  <Typography variant={'body2'}>
                    {tier.amount}% of upfront revenue {tier.maximum && `up to ${formatCurrency(tier.maximum.value, 0)}`}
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
