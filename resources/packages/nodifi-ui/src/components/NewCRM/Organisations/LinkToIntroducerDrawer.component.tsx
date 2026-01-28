import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Divider,
  IconButton,
  InputAdornment,
  ListItem,
  ListItemButton,
  ListItemText,
  Radio,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { useState } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';

export const LinkToIntroducerDrawer = () => {
  const [, close, isOpen] = useModal(Modal.LinkToIntroducerDrawer);

  // Mock data
  const mockContacts = [
    {
      id: '1',
      title: 'Wine Brothers',
      subtitles: ['Partnership ', 'ABN 12 345 678 901'],
    },
    {
      id: '2',
      title: 'Wine Brothers',
      subtitles: ['Partnership ', 'ABN 12 345 678 901'],
    },
    {
      id: '3',
      title: 'Wine Brothers',
      subtitles: ['Partnership ', 'ABN 12 345 678 901'],
    },
    {
      id: '4',
      title: 'Wine Brothers',
      subtitles: ['Partnership ', 'ABN 12 345 678 901'],
    },
  ];

  const [filters, setFilters] = useState('');
  const [selectedContact, setSelectedContact] = useState<string | null>(null);

  const filteredContacts = mockContacts.filter(
    (contact) =>
      contact.title.toLowerCase().includes(filters.toLowerCase()) ||
      contact.subtitles.some((subtitle) => subtitle.toLowerCase().includes(filters.toLowerCase()))
  );
  return (
    <BaseDrawer
      open={isOpen}
      title="Link to Introducer"
      onClose={close}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      primaryAction={{
        text: 'Save',
        onClick: close,
      }}
      disableContentPadding
      size={630}
    >
      <Stack spacing={2}>
        <Stack paddingX={3}>
          <TextField
            fullWidth
            placeholder="Search this list"
            value={filters}
            onChange={(e) => setFilters(e.target.value)}
            slotProps={{
              htmlInput: {
                style: { textAlign: 'right' },
              },
              input: {
                startAdornment: (
                  <InputAdornment position={'start'}>
                    <SearchOutlined sx={{ color: 'text.secondary' }} />
                  </InputAdornment>
                ),
              },
            }}
          />
        </Stack>
        <Stack>
          <Divider />
          {filteredContacts.map((contact) => (
            <ListItem key={contact.id} disablePadding divider>
              <ListItemButton onClick={() => setSelectedContact(contact.id)} dense sx={{ paddingX: 2.5, paddingY: 1 }}>
                <Radio
                  edge="start"
                  checked={selectedContact === contact.id}
                  value={contact.id}
                  tabIndex={-1}
                  disableRipple
                />
                <ListItemText>
                  <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                    <Stack>
                      <Typography>{contact.title}</Typography>
                      <Typography variant={'small'} color={'textSecondary'}>
                        {contact.subtitles.length > 0 ? contact.subtitles.join(' • ') : ''}
                      </Typography>
                    </Stack>
                  </Stack>
                </ListItemText>
                <IconButton
                  color={'info'}
                  onClick={(e) => {
                    e.stopPropagation();
                    window.open(`/organisations/${contact.id}`, '_blank');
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
