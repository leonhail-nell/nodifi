import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Avatar,
  Checkbox,
  Divider,
  IconButton,
  ListItem,
  ListItemButton,
  ListItemText,
  Stack,
  TextField,
  Typography,
  styled,
} from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { BaseDrawerSizes, Modal } from '../../constants';
import {
  useAddOrganisationKeyContact,
  useDebounce,
  useGetApplicableKeyContactsInfinite,
  useModal,
  useValidatedParams,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

const StyledAvatar = styled(Avatar)(({ theme }) => ({
  backgroundColor: theme.palette.success.lighter,
  borderRadius: 12,
  height: 32,
  width: 32,
  fontSize: 16,
}));

export const AddKeyContactDrawer = () => {
  const { addNotification } = useNotifications();
  const { organisation } = useValidatedParams(['organisation']);
  const [filter, setFilter] = useState('');
  const { ref: inViewRef, inView } = useInView();
  const [selectedContacts, setSelectedContacts] = useState<string[]>([]);
  const [, close, isOpen] = useModal(Modal.AddKeyContactDrawer);
  const { mutate: addKeyContact, isPending: isAddingMember } = useAddOrganisationKeyContact();
  const debouncedFilters = useDebounce(filter, 400);
  const { items, fetchNextPage, hasNextPage, isFetchingNextPage, isFetching } = useGetApplicableKeyContactsInfinite({
    organisation,
    filter: debouncedFilters,
  });

  const transformSubtitles = useCallback((subtitles: string[]) => {
    return subtitles.join(' • ');
  }, []);

  const handleClose = useCallback(() => {
    setSelectedContacts([]);
    setFilter('');
    close();
  }, [close, setFilter, setSelectedContacts]);

  const handleSave = useCallback(() => {
    if (!organisation) return;

    addKeyContact(
      { organisation, data: { individuals: selectedContacts } },
      {
        onSuccess: () => {
          handleClose();
          addNotification({ title: 'Successfully Key Contact Added', severity: 'success' });
        },
        onError: () => {
          addNotification({ title: 'Failed to add key contact', severity: 'error' });
          handleClose();
        },
      }
    );
  }, [selectedContacts, addNotification, organisation, addKeyContact, handleClose]);

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  return (
    <BaseDrawer
      data-testid={'add-member-drawer'}
      open={isOpen}
      title={'Add Contact'}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isAddingMember || isFetching,
          disabled: selectedContacts.length === 0,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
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
            value={filter}
            onChange={(e) => setFilter(e.target.value)}
            slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
          />
        </Stack>
        <Stack>
          <Divider />
          {items?.map((contact) => (
            <ListItem key={contact.id} disablePadding divider>
              <ListItemButton
                onClick={() =>
                  setSelectedContacts((previousSelectedContacts) => {
                    if (previousSelectedContacts.includes(contact.id)) {
                      return previousSelectedContacts.filter((prev) => prev !== contact.id);
                    }

                    return [...previousSelectedContacts, contact.id];
                  })
                }
                dense
              >
                <Checkbox
                  edge="start"
                  checked={selectedContacts.includes(contact.id)}
                  value={contact.id}
                  tabIndex={-1}
                  disableRipple
                />
                <ListItemText>
                  <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                    <StyledAvatar>
                      <PersonOutlineOutlined color={'success'} />
                    </StyledAvatar>
                    <Stack>
                      <Typography>{contact.title}</Typography>
                      <Typography variant={'small'} color={'textSecondary'}>
                        {transformSubtitles(contact.subtitles)}
                      </Typography>
                    </Stack>
                  </Stack>
                </ListItemText>
                <IconButton
                  color={'info'}
                  onClick={(e) => {
                    e.stopPropagation();
                    window.open(`/individuals/${contact.id}`, '_blank');
                  }}
                >
                  <LaunchOutlined fontSize={'small'} />
                </IconButton>
              </ListItemButton>
            </ListItem>
          ))}
          <ListItem ref={inViewRef} sx={{ height: 1, '&:hover': { background: 'none' }, cursor: 'auto' }} />
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
