import { Avatar, Stack, Typography } from '@mui/material';
import { getUserInitials } from '@nodifi/utils';
import { memo, MouseEvent, useMemo } from 'react';

export const AssigneeAvatar = memo(
  ({
    firstName,
    lastName,
    fullName,
    hover = true,
    onClick,
  }: {
    firstName?: string | null;
    lastName?: string | null;
    fullName?: string;
    hover?: boolean;
    onClick?: (e: MouseEvent<HTMLElement>) => void;
  }) => {
    const name = useMemo(() => (fullName === undefined || fullName === '' ? null : fullName), [fullName]);

    return (
      <Stack
        direction={'row'}
        alignItems="center"
        spacing={1}
        onClick={onClick}
        sx={{
          cursor: hover ? 'pointer' : 'auto',
        }}
      >
        <Avatar
          variant={'circular'}
          sx={(theme) => ({
            bgcolor: name ? theme.palette.primary.main : theme.palette.grey['100'],
            borderColor: theme.palette.secondary.main,
            color: theme.palette.tertiary.main,
            p: 0.5,
            width: 24,
            height: 24,
          })}
        >
          <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.tertiary.main })}>
            {getUserInitials(firstName || '', lastName || '')}
          </Typography>
        </Avatar>
        <Typography color={'textSecondary'}>{name ?? 'Unassigned'}</Typography>
      </Stack>
    );
  }
);
