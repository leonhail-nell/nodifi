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
import { useCallback, useMemo, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../constants';
import {
  useAddOrganisationKeyContact,
  useDebounce,
  useGetApplicableKeyContacts,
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
  const [selectedContacts, setSelectedContacts] = useState<string[]>([]);
  const [filters, setFilters] = useState('');
  const [, close, isOpen] = useModal(Modal.AddKeyContactDrawer);
  const { mutate: addKeyContact, isPending: isAddingMember } = useAddOrganisationKeyContact();
  const debouncedFilters = useDebounce(filters, 400);
  const { data: organisationContacts } = useGetApplicableKeyContacts(organisation);

  const transformSubtitles = useCallback((subtitles: string[]) => {
    return subtitles.join(' • ');
  }, []);

  const filteredContacts = useMemo(
    () =>
      organisationContacts?.data.filter(
        (contact) =>
          contact.title.toLowerCase().includes(debouncedFilters.toLowerCase()) ||
          transformSubtitles(contact.subtitles).toLowerCase().includes(debouncedFilters.toLowerCase())
      ),
    [organisationContacts, debouncedFilters, transformSubtitles]
  );

  const handleSave = useCallback(() => {
    if (!organisation) return;

    addKeyContact(
      { organisation, data: { individuals: selectedContacts } },
      {
        onSuccess: () => {
          close();
          addNotification({ title: 'Successfully Key Contact Added', severity: 'success' });
        },
        onError: () => {
          addNotification({ title: 'Failed to add key contact', severity: 'error' });
        },
      }
    );
  }, [selectedContacts, addNotification, organisation, addKeyContact, close]);

  return (
    <BaseDrawer
      data-testid={'add-member-drawer'}
      open={isOpen}
      title={'Add Contact'}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isAddingMember,
          disabled: selectedContacts.length === 0,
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
          {filteredContacts?.map((contact) => (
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
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
