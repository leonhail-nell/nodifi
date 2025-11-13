import ChevronRight from '@mui/icons-material/ChevronRight';
import { ButtonBase, Stack, Typography } from '@mui/material';
import { ReactNode } from 'react';
import { Link } from 'react-router-dom';

type ApplicationHomeNavButtonProps = {
  icon?: ReactNode;
  label: string;
  to: string;
  disabled?: boolean;
};

export const ApplicationHomeNavButton = ({
  icon = null,
  label,
  to,
  disabled = false,
}: ApplicationHomeNavButtonProps) => {
  return (
    <ButtonBase
      component={Link}
      to={to}
      disabled={disabled}
      sx={{
        py: 2,
        width: '100%',
      }}
    >
      <Stack width={'100%'} direction={'row'} alignItems={'center'} spacing={1}>
        {!!icon && icon}

        <Typography variant={'body2'} width={'100%'} textAlign={'left'}>
          {label}
        </Typography>

        {!disabled && <ChevronRight />}
      </Stack>
    </ButtonBase>
  );
};
