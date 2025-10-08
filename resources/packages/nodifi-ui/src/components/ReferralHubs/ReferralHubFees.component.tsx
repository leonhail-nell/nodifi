import { Divider, Stack, Tooltip, Typography } from '@mui/material';
import { formatCurrency, isFlatFeeData } from '@nodifi/utils';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

export const ReferralHubFees = ({ fees }: { fees?: App.ReferralHubs.Data.ReferralFees.ReferralFeeData[] }) => {
  return (
    <LayoutGrid spacing={4} breakPoints={{ xs: 12, sm: 6, xl: 4 }} width={'100%'}>
      {fees?.map((fee, index) => (
        <Stack spacing={1} key={index}>
          <Typography variant={'h6'}>{fee.loanType}</Typography>
          <Divider />

          {fee.feeType === 'flat-fee' && (
            <Typography color={'text.secondary'} sx={{ fontWeight: 400 }}>
              Tiered fee based on Net Amount Financed
            </Typography>
          )}

          <Stack spacing={1}>
            {fee.fees.map((tier, index) =>
              isFlatFeeData(tier) ? (
                <LayoutGrid spacing={4} width={'100%'} key={`flat-${index}`}>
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
                <LayoutGrid breakPoints={{ xs: 6 }} key={`percentage-${index}`}>
                  <Typography variant={'body2'}>
                    {tier.amount}% of upfront revenue {tier.maximum && `up to ${formatCurrency(tier.maximum.value, 0)}`}
                  </Typography>
                </LayoutGrid>
              )
            )}
          </Stack>
          {fee.additionalFees.length > 0 && (
            <Typography variant={'caption'} color={'text.secondary'}>
              The following additional fees may also be applicable:{' '}
              <Stack paddingLeft={1}>
                {fee.additionalFees.map((additionalFee) => (
                  <Tooltip key={additionalFee.id} title={additionalFee.description} placement={'left'}>
                    <Typography variant={'caption'}>
                      - {additionalFee.formattedName} ({additionalFee.amount?.currency})
                    </Typography>
                  </Tooltip>
                ))}
              </Stack>
            </Typography>
          )}
        </Stack>
      ))}
    </LayoutGrid>
  );
};
