import { Box, Typography } from '@mui/material';
import { LenderLogosFromSlug } from '../../constants';

export const LenderLogo = ({
  name,
  slug,
  maxWidth = 256,
  maxHeight = 32,
}: {
  name?: string;
  slug?: string;
  maxWidth?: number;
  maxHeight?: number;
}) => {
  if (!slug && !name) {
    return <Typography variant={'body2'}>Other</Typography>;
  }

  return slug && slug !== 'other' && LenderLogosFromSlug[slug] ? (
    <Box component={'img'} maxWidth={maxWidth} maxHeight={maxHeight} src={LenderLogosFromSlug[slug]} alt={name} />
  ) : (
    <Typography variant={'body2'}>{name}</Typography>
  );
};
