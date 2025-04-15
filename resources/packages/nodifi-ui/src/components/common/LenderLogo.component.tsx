import { Box, Typography } from '@mui/material';
import { LenderLogosFromSlug } from '../../constants';

export const LenderLogo = ({
  lenderDetails,
}: {
  lenderDetails?:
    | App.Enablement.Data.Responses.LenderDetailsData
    | App.Enablement.Data.Responses.BidSecondaryLenderData;
}) => {
  if (!lenderDetails?.lender?.slug && !lenderDetails?.lender?.name) {
    return <Typography variant={'body2'}>No Lender Set</Typography>;
  }

  return lenderDetails?.lender?.slug &&
    lenderDetails?.lender?.slug !== 'other' &&
    LenderLogosFromSlug[lenderDetails?.lender?.slug ?? ''] ? (
    <Box
      component={'img'}
      maxWidth={256}
      height={32}
      src={LenderLogosFromSlug[lenderDetails?.lender?.slug ?? '']}
      alt={lenderDetails?.lender?.name}
    />
  ) : (
    <Typography variant={'body2'}>{lenderDetails?.lender?.name}</Typography>
  );
};
