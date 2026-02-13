import { Box, Typography } from '@mui/material';
import { LenderLogosFromSlug } from '../../constants';

export const LenderLogo = ({
  name,
  slug,
  maxWidth = 256,
  maxHeight = 32,
  fallbackToOther = true,
}: {
  name?: string;
  slug?: string;
  maxWidth?: number;
  maxHeight?: number;
  fallbackToOther?: boolean;
}) => {
  if (!slug && !name) {
    return fallbackToOther ? <Typography variant={'body2'}>Other</Typography> : null;
  }

  return slug && slug !== 'other' && LenderLogosFromSlug[slug] ? (
    <Box component={'img'} maxWidth={maxWidth} maxHeight={maxHeight} src={LenderLogosFromSlug[slug]} alt={name} />
  ) : (
    <Typography variant={'body2'}>{name}</Typography>
  );
};
