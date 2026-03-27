import { styled, Typography, TypographyProps } from '@mui/material';
import { ReactNode } from 'react';

export interface ContactLinkProps extends TypographyProps {
  href?: string;
  value: ReactNode;
}

const StyledTypography = styled(Typography)<{ href?: string }>(({ theme, href }) => ({
  ...(href && {
    '&:hover': {
      color: theme.palette.info.main,
      textDecoration: 'underline',
    },
  }),
}));

export const ContactLink = ({ href, value, ...rest }: ContactLinkProps) => {
  return (
    <StyledTypography component={href ? 'a' : 'span'} href={href} {...rest}>
      {value}
    </StyledTypography>
  );
};
