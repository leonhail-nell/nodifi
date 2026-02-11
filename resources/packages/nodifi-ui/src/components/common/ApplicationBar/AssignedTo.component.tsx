import { Stack } from '@mui/material';
import { MouseEvent, ReactNode, useCallback, useState } from 'react';
import { AssigneeAvatar } from './AssigneeAvatar.component';
import { AssigneeMenu } from './AssigneeMenu.component';

type AssignedToProps = {
  canUpdateAssignee: boolean;
  currentAssignee: {
    firstName?: string;
    lastName?: string;
    name?: string;
  };
  assignees: App.Data.UserListData[];
  onAssign: (newAssignee: App.Data.UserListData) => void;
};

export const AssignedTo = ({
  assignees,
  currentAssignee,
  canUpdateAssignee = false,
  onAssign,
}: AssignedToProps): ReactNode => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleOpenMenu = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      e.stopPropagation();
      if (canUpdateAssignee) {
        setAnchorEl(e.currentTarget);
      }
    },
    [canUpdateAssignee]
  );

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleAssign = useCallback(
    (assignee: App.Data.UserListData) => {
      onAssign(assignee);
      setAnchorEl(null);
    },
    [onAssign]
  );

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
        '&:hover': canUpdateAssignee
          ? {
              cursor: 'pointer',
              borderColor: 'grey.300',
            }
          : {},
      }}
      onClick={handleOpenMenu}
    >
      <AssigneeAvatar
        firstName={currentAssignee?.firstName}
        lastName={currentAssignee?.lastName}
        fullName={currentAssignee?.name}
        hover={canUpdateAssignee}
      />

      <AssigneeMenu anchor={anchorEl} assignees={assignees} onSelect={handleAssign} handleClose={handleClose} />
    </Stack>
  );
};
