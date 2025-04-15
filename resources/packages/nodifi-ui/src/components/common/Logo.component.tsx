import { Box, BoxProps } from '@mui/material';

export interface LogoProps extends BoxProps {
  src: string;
  alt?: string;
}

export const Logo = ({ src, alt, ...rest }: LogoProps) => {
  return <Box component={'img'} src={src} alt={alt} loading={'lazy'} {...rest} />;
};
