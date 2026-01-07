import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Checkbox,
  CircularProgress,
  Divider,
  IconButton,
  ListItem,
  ListItemButton,
  ListItemText,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback, useLayoutEffect, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../constants';
import {
  useAddGroupMember,
  useDebounce,
  useGetGroupMembers,
  useModal,
  useSearchIndividual,
  useValidatedParams,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

export const AddMemberDrawer = () => {
  const { addNotification } = useNotifications();
  const { group } = useValidatedParams(['group']);
  const [selectedMembers, setSelectedMembers] = useState<string[]>([]);
  const [filters, setFilters] = useState('');
  const [, close, isOpen] = useModal(Modal.AddMemberDrawer);
  const { mutate: addMember, isPending: isAddingMember } = useAddGroupMember();
  const debouncedFilters = useDebounce(filters, 400);
  const { data: groupMembers } = useGetGroupMembers({ group });
  const { data: searchIndividualData, isFetching: isFetchingSearchIndividual } = useSearchIndividual({
    group: group,
    filter: debouncedFilters,
  });

  const handleSave = useCallback(() => {
    if (!group) return;

    addMember(
      { group, data: { individualIds: selectedMembers } },
      {
        onSuccess: () => {
          close();
          addNotification({ title: 'Successfully Member Added', severity: 'success' });
        },
        onError: () => {
          addNotification({ title: 'Failed to add member', severity: 'error' });
        },
      }
    );
  }, [selectedMembers, addNotification, group, addMember, close]);

  useLayoutEffect(() => {
    setSelectedMembers((groupMembers || [])?.map((m) => m.id));
  }, [groupMembers, setSelectedMembers]);

  return (
    <BaseDrawer
      data-testid={'add-member-drawer'}
      open={isOpen}
      title={'Add Member'}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isFetchingSearchIndividual || isAddingMember,
          disabled: selectedMembers.length === 0,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={BaseDrawerSizes.lg}
      disableContentPadding
    >
      <Stack spacing={2}>
        <Stack paddingX={3}>
          <TextField
            fullWidth
            placeholder="Search this list"
            value={filters}
            onChange={(e) => setFilters(e.target.value)}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
        <Stack>
          <Divider />
          {isFetchingSearchIndividual && (
            <CircularProgress sx={{ position: 'sticky', top: '50%', left: '50%', marginTop: 2 }} />
          )}
          {searchIndividualData?.data.map((member) => (
            <ListItem key={member.id} disablePadding divider>
              <ListItemButton
                onClick={() =>
                  setSelectedMembers((previousSelectedMembers) => {
                    if (previousSelectedMembers.includes(member.id)) {
                      return previousSelectedMembers.filter((prev) => prev !== member.id);
                    }

                    return [...previousSelectedMembers, member.id];
                  })
                }
                dense
              >
                <Checkbox
                  edge="start"
                  checked={selectedMembers.includes(member.id)}
                  value={member.id}
                  tabIndex={-1}
                  disableRipple
                />
                <ListItemText>
                  <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                    <IconButton color={'grey'}>
                      <PersonOutlineOutlined />
                    </IconButton>
                    <Stack>
                      <Typography>{member.name}</Typography>
                      <Typography variant={'small'} color={'textSecondary'}>
                        {`${member.phone ?? ''} - ${member.email ?? ''}`}
                      </Typography>
                    </Stack>
                  </Stack>
                </ListItemText>
                <IconButton color={'info'}>
                  <LaunchOutlined fontSize={'small'} />
                </IconButton>
              </ListItemButton>
            </ListItem>
          ))}
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
