import { Menu, Stack, TextField, Typography } from '@mui/material';
import { simpleFuzzyMatch } from '@nodifi/utils';
import { memo, MouseEvent, useMemo, useState } from 'react';
import { AssigneeAvatar } from './AssigneeAvatar.component';

export const AssigneeMenu = memo(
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

    const filteredAssignees = useMemo(() => {
      if (!searchTerm.trim()) {
        return assignees;
      }

      return assignees?.filter((assignee) => {
        const fullName = assignee.name || '';
        const firstName = assignee.firstName || '';
        const lastName = assignee.lastName || '';

        return (
          simpleFuzzyMatch(fullName, searchTerm) ||
          simpleFuzzyMatch(firstName, searchTerm) ||
          simpleFuzzyMatch(lastName, searchTerm)
        );
      });
    }, [assignees, searchTerm]);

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
                onClick={(e) => {
                  e.stopPropagation();
                  onSelect(assignee);
                }}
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
