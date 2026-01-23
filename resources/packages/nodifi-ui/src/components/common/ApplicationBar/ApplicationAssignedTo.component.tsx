import { Avatar, Menu, Stack, TextField, Typography } from '@mui/material';
import { getUserInitials } from '@nodifi/utils';
import { memo, MouseEvent, ReactNode, useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import { useApplication, useChangeApplicationOwner, useGetAvailableOwners } from '../../../hooks';
import { useNotifications, usePlatformContext } from '../../../providers';

const AssigneeAvatar = memo(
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
    return (
      <Stack
        direction={'row'}
        alignItems="center"
        spacing={1}
        onClick={onClick}
        sx={
          hover
            ? {
                cursor: 'pointer',
              }
            : {}
        }
      >
        <Avatar
          variant={'circular'}
          sx={(theme) => ({
            bgcolor: theme.palette.primary.main,
            borderColor: theme.palette.secondary.main,
            color: theme.palette.tertiary.main,
            p: 0.5,
            width: 24,
            height: 24,
          })}
        >
          <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.tertiary.main })}>
            {getUserInitials(firstName || '', lastName || '', true)}
          </Typography>
        </Avatar>
        <Typography variant={'body1'}>{fullName}</Typography>
      </Stack>
    );
  }
);

const AssigneeMenu = memo(
  ({
    anchor,
    assignees,
    onSelect,
    handleClose,
  }: {
    anchor: HTMLElement | null;
    handleClose: (e: MouseEvent<HTMLElement>) => void;
    onSelect: (assignee: App.Data.UserListData) => void;
    assignees?: App.Data.UserListData[];
  }) => {
    const [searchTerm, setSearchTerm] = useState('');

    // Abstration to util - simpleFuzzyMatch
    const fuzzyMatch = useCallback((text: string, search: string): boolean => {
      const searchLower = search.toLowerCase();
      const textLower = text.toLowerCase();

      // Simple substring match
      if (textLower.includes(searchLower)) {
        return true;
      }

      // Fuzzy match: check if all characters in search appear in order in text
      let searchIndex = 0;
      for (let i = 0; i < textLower.length && searchIndex < searchLower.length; i++) {
        if (textLower[i] === searchLower[searchIndex]) {
          searchIndex++;
        }
      }
      return searchIndex === searchLower.length;
    }, []);

    const filteredAssignees = useMemo(() => {
      if (!searchTerm.trim()) {
        return assignees;
      }

      return assignees?.filter((assignee) => {
        const fullName = assignee.name || '';
        const firstName = assignee.firstName || '';
        const lastName = assignee.lastName || '';

        return (
          fuzzyMatch(fullName, searchTerm) || fuzzyMatch(firstName, searchTerm) || fuzzyMatch(lastName, searchTerm)
        );
      });
    }, [assignees, searchTerm, fuzzyMatch]);

    return (
      <Menu
        anchorEl={anchor}
        open={Boolean(anchor)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 270,
              marginTop: 0.5,
              marginLeft: -1,
            },
          },
        }}
      >
        <Stack spacing={1} px={1.5} py={1}>
          <TextField
            size="small"
            placeholder="Search assignees..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            onClick={(e) => e.stopPropagation()}
            autoFocus
            fullWidth
          />
          {filteredAssignees && filteredAssignees.length > 0 ? (
            filteredAssignees.map((assignee) => (
              <AssigneeAvatar
                key={assignee.id}
                firstName={assignee.firstName}
                lastName={assignee.lastName}
                fullName={assignee.name}
                onClick={() => onSelect(assignee)}
              />
            ))
          ) : (
            <Typography variant="body2" color="text.secondary" sx={{ p: 2, textAlign: 'center' }}>
              No results found
            </Typography>
          )}
        </Stack>
      </Menu>
    );
  }
);

export const ApplicationAssignedTo = (): ReactNode => {
  const { application } = useParams();
  const { isAfx } = usePlatformContext();
  const { data: applicationData } = useApplication(application);
  const { data: assignees } = useGetAvailableOwners({ application });
  const { mutate: changeApplicationOwner } = useChangeApplicationOwner();
  const { addNotification } = useNotifications();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const canUpdateOwner = useMemo(
    () => !!applicationData?.applicationUserContext?.canUpdateApplicationOwner,
    [applicationData]
  );

  const handleOpenMenu = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      e.stopPropagation();
      if (canUpdateOwner) {
        setAnchorEl(e.currentTarget);
      }
    },
    [canUpdateOwner]
  );

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleSubmitApplicationOwner = useCallback(
    (assignee: App.Data.UserListData) => {
      changeApplicationOwner(
        {
          application,
          data: { assignTo: assignee.id },
        },
        {
          onSuccess: () => {
            setAnchorEl(null);
            addNotification({
              title: 'Changes have been saved.',
              severity: 'success',
            });
          },
          onError: () => {
            addNotification({
              title: 'Error updating application owner.',
              severity: 'error',
            });
          },
        }
      );
    },
    [application, changeApplicationOwner, addNotification]
  );

  if (isAfx) {
    return undefined;
  }

  return (
    <Stack
      direction={'row'}
      spacing={1}
      alignItems={'center'}
      sx={{
        border: '1px solid',
        borderColor: 'grey.100',
        borderRadius: 1,
        p: 1,
        width: '100%',
        '&:hover': canUpdateOwner
          ? {
              cursor: 'pointer',
              borderColor: 'grey.300',
            }
          : {},
      }}
      onClick={handleOpenMenu}
    >
      <AssigneeAvatar
        firstName={applicationData?.ownerFirstName}
        lastName={applicationData?.ownerLastName}
        fullName={applicationData?.ownerName}
        hover={canUpdateOwner}
      />

      <AssigneeMenu
        anchor={anchorEl}
        assignees={assignees?.data}
        onSelect={handleSubmitApplicationOwner}
        handleClose={handleClose}
      />
    </Stack>
  );
};
