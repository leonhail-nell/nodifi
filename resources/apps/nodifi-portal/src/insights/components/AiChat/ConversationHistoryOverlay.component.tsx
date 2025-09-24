import { useArchiveInteraction } from '@/insights/hooks/useArchiveInteraction';
import { useInteractions } from '@/insights/hooks/useInteractions';
import AddCommentOutlined from '@mui/icons-material/AddCommentOutlined';
import DriveFileRenameOutline from '@mui/icons-material/DriveFileRenameOutline';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import MoreVert from '@mui/icons-material/MoreVert';
import PushPinOutlined from '@mui/icons-material/PushPinOutlined';
import Search from '@mui/icons-material/Search';
import {
  Box,
  Button,
  Divider,
  IconButton,
  InputAdornment,
  List,
  ListItem,
  ListItemIcon,
  ListItemText,
  Menu,
  MenuItem,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { Fragment, MouseEvent, useCallback, useMemo, useState } from 'react';
import { Overlay } from './Overlay.component';

type ConversationHistoryProps = {
  isOpen: boolean;
  onClose: () => void;
  onSelectInteraction: (interaction: App.Insights.Data.Responses.InteractionData) => void;
  onNewConversation: () => void;
};

export const ConversationHistoryOverlay = ({
  isOpen,
  onClose,
  onSelectInteraction,
  onNewConversation,
}: ConversationHistoryProps) => {
  const { data: interactions } = useInteractions();
  const { mutate: archiveInteraction } = useArchiveInteraction();
  const [searchTerm, setSearchTerm] = useState('');

  const handleNewConversation = useCallback(() => {
    onNewConversation();
    onClose();
  }, [onClose, onNewConversation]);

  const handleChangeInteraction = (interaction: App.Insights.Data.Responses.InteractionData) => {
    onSelectInteraction(interaction);
    onClose();
  };

  const handleArchive = useCallback(
    (interaction: App.Insights.Data.Responses.InteractionData) => {
      archiveInteraction({ interactionId: interaction.id });
    },
    [archiveInteraction]
  );

  const filteredInteractions = useMemo(
    () =>
      interactions?.filter((interaction) => {
        const firstMessage = interaction.messages[0]?.content ?? '';
        return firstMessage.toLowerCase().includes(searchTerm.toLowerCase());
      }),
    [interactions, searchTerm]
  );

  return (
    <Overlay isOpen={isOpen} onClose={onClose}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems="center" paddingX={2}>
        <Typography variant="h6">Conversation History</Typography>

        <Button startIcon={<AddCommentOutlined />} variant={'text'} color={'info'} onClick={handleNewConversation}>
          New Conversation
        </Button>
      </Stack>

      <Box paddingX={2} width={'100%'}>
        <TextField
          fullWidth
          onChange={(e) => setSearchTerm(e.target.value)}
          slotProps={{
            input: {
              startAdornment: (
                <InputAdornment position="start">
                  <Search />
                </InputAdornment>
              ),
            },
          }}
        />
      </Box>

      <List sx={{ overflow: 'auto' }}>
        {filteredInteractions?.map((interaction, index) => (
          <Fragment key={interaction.id}>
            <Stack direction={'row'} alignItems={'center'} key={interaction.id} spacing={2}>
              <ListItem
                key={index}
                onClick={() => handleChangeInteraction(interaction)}
                sx={{ paddingY: 1.5, paddingLeft: 2, paddingRight: 0, cursor: 'pointer' }}
              >
                <Box>
                  <Typography
                    flexGrow={1}
                    sx={{
                      cursor: 'pointer',
                      display: '-webkit-box',
                      WebkitLineClamp: 2,
                      overflow: 'hidden',
                      WebkitBoxOrient: 'vertical',
                    }}
                  >
                    {interaction.messages[0]?.content ?? 'No messages'}
                  </Typography>
                </Box>
              </ListItem>

              <Box
                sx={{
                  paddingY: 1.5,
                  paddingRight: 2,
                }}
              >
                <ConversationActionsMenu onArchive={() => handleArchive(interaction)} />
              </Box>
            </Stack>

            <Divider />
          </Fragment>
        ))}
      </List>
    </Overlay>
  );
};

type ConversationActionsMenuProps = {
  onArchive?: () => void;
};

const ConversationActionsMenu = ({ onArchive }: ConversationActionsMenuProps) => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const open = Boolean(anchorEl);

  const handleClickOptions = useCallback((e: MouseEvent<HTMLButtonElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = (e: MouseEvent<HTMLButtonElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  };

  const handleClickArchive = useCallback(() => {
    onArchive?.();
    setAnchorEl(null);
  }, [onArchive]);

  return (
    <>
      <IconButton size={'small'} onClick={handleClickOptions}>
        <MoreVert fontSize={'small'} />
      </IconButton>

      <Menu id="conversation-history-actions-menu" anchorEl={anchorEl} open={open} onClose={handleClose}>
        <MenuItem disabled>
          <ListItemIcon>
            <DriveFileRenameOutline fontSize="small" />
          </ListItemIcon>

          <ListItemText>Rename</ListItemText>
        </MenuItem>

        <MenuItem disabled>
          <ListItemIcon>
            <PushPinOutlined fontSize="small" />
          </ListItemIcon>

          <ListItemText>Pin / Unpin</ListItemText>
        </MenuItem>

        <MenuItem onClick={handleClickArchive}>
          <ListItemIcon>
            <Inventory2Outlined fontSize="small" />
          </ListItemIcon>

          <ListItemText>Archive</ListItemText>
        </MenuItem>
      </Menu>
    </>
  );
};
