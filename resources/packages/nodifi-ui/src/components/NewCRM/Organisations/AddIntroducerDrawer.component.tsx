import LaunchOutlined from '@mui/icons-material/LaunchOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchOutlined from '@mui/icons-material/SearchOutlined';
import {
  Avatar,
  Divider,
  IconButton,
  ListItem,
  ListItemButton,
  ListItemText,
  Stack,
  styled,
  TextField,
  Typography,
} from '@mui/material';
import { useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';

const StyledAvatar = styled(Avatar)(({ theme }) => ({
  backgroundColor: theme.palette.success.lighter,
  borderRadius: 12,
  height: 40,
  width: 40,
  fontSize: 16,
}));

export const AddIntroducerDrawer = () => {
  const [, close, isOpen] = useModal(Modal.AddIntroducerDrawer);
  const [filters, setFilters] = useState('');

  const mockContacts = [
    {
      id: '1',
      title: 'John Smith',
      subtitles: ['john.smith@email.com', 'Broker'],
    },
    {
      id: '2',
      title: 'Sarah Johnson',
      subtitles: ['sarah.johnson@email.com', 'Financial Advisor'],
    },
    {
      id: '3',
      title: 'Mike Wilson',
      subtitles: ['mike.wilson@email.com', 'Mortgage Broker'],
    },
    {
      id: '4',
      title: 'Emma Davis',
      subtitles: ['emma.davis@email.com', 'Loan Officer'],
    },
  ];

  const transformSubtitles = (subtitles: string[]) => {
    return subtitles.join(' • ');
  };

  const filteredIntroducers = mockContacts.filter(
    (contact) =>
      contact.title.toLowerCase().includes(filters.toLowerCase()) ||
      contact.subtitles.some((subtitle) => subtitle.toLowerCase().includes(filters.toLowerCase()))
  );

  return (
    <BaseDrawer
      open={isOpen}
      title="Add Introducer"
      onClose={close}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      disableContentPadding
      size={BaseDrawerSizes.lg}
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
          {filteredIntroducers?.map((introducer) => (
            <ListItem key={introducer.id} disablePadding divider>
              <ListItemButton onClick={() => console.log(introducer.id)} dense>
                <ListItemText>
                  <Stack direction={'row'} spacing={2} alignItems={'start'} justifyContent={'start'}>
                    <StyledAvatar>
                      <PersonOutlineOutlined color={'success'} />
                    </StyledAvatar>
                    <Stack>
                      <Typography>{introducer.title}</Typography>
                      <Typography variant={'small'} color={'textSecondary'}>
                        {transformSubtitles(introducer.subtitles)}
                      </Typography>
                    </Stack>
                  </Stack>
                </ListItemText>
                <IconButton
                  color={'info'}
                  onClick={(e) => {
                    e.stopPropagation();
                    window.open(`/individuals/${introducer.id}`, '_blank');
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
