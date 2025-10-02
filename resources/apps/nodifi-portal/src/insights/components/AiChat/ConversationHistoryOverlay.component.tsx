import { useArchiveInteraction } from '@/insights/hooks/useArchiveInteraction';
import { useInteractions } from '@/insights/hooks/useInteractions';
import { useUpdateInteraction } from '@/insights/hooks/useUpdateInteraction';
import AddCommentOutlined from '@mui/icons-material/AddCommentOutlined';
import DriveFileRenameOutline from '@mui/icons-material/DriveFileRenameOutline';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import MoreVert from '@mui/icons-material/MoreVert';
import PushPin from '@mui/icons-material/PushPin';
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
import { Modal, useDebounce, useModal } from '@nodifi/ui';
import { Fragment, MouseEvent, useCallback, useState } from 'react';
import { EditConversationTitleDialog } from './EditConversationTitleDialog.component';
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
  const [searchTerm, setSearchTerm] = useState<string>();
  const debouncedInput = useDebounce(searchTerm, 250);
  const [rowsPerPage, setRowsPerPage] = useState(100);
  const { data, hasNextPage, isFetching } = useInteractions(rowsPerPage, debouncedInput);
  const interactions = data?.data;
  const { mutate: updateInteraction } = useUpdateInteraction();
  const { mutate: archiveInteraction } = useArchiveInteraction();
  const [interactionToRename, setInteractionToRename] = useState<App.Insights.Data.Responses.InteractionData>();
  const [open, close, editConversationTitleDialogIsOpen] = useModal(Modal.EditConversationTitleDialog);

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

  const handleUpdatePinned = useCallback(
    (interaction: App.Insights.Data.Responses.InteractionData) => {
      updateInteraction({ interaction: interaction.id, pinned: !interaction.pinned });
    },
    [updateInteraction]
  );

  const handleRename = useCallback(
    (interaction: App.Insights.Data.Responses.InteractionData) => {
      setInteractionToRename(interaction);
      open();
    },
    [open]
  );

  const handleSearchChange = useCallback((value: string) => {
    setSearchTerm(value);
    setRowsPerPage(100);
  }, []);

  const handleLoadMore = useCallback(() => {
    setRowsPerPage((prev) => prev + 25);
  }, []);

  return (
    <Overlay isOpen={isOpen} onClose={onClose}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems="center" paddingX={2}>
        <Typography variant="h6">Conversation History</Typography>

        <Button startIcon={<AddCommentOutlined />} variant={'text'} color={'info'} onClick={handleNewConversation}>
          New Conversation
        </Button>
      </Stack>

      <EditConversationTitleDialog
        interaction={interactionToRename}
        open={editConversationTitleDialogIsOpen}
        onClose={close}
      />

      <Box paddingX={2} width={'100%'}>
        <TextField
          fullWidth
          onChange={(e) => handleSearchChange(e.target.value)}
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
        {interactions?.map((interaction, index) => (
          <Fragment key={interaction.id}>
            <Stack direction={'row'} alignItems={'center'} key={interaction.id} spacing={2}>
              <ListItem
                key={index}
                onClick={() => handleChangeInteraction(interaction)}
                sx={{ paddingY: 1.5, paddingLeft: 2, paddingRight: 0, cursor: 'pointer' }}
              >
                {interaction.pinned && (
                  <ListItemIcon
                    sx={{
                      marginRight: 1,
                      minWidth: 'unset',
                    }}
                  >
                    <PushPin />
                  </ListItemIcon>
                )}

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
                    {interaction.title ?? 'Untitled Conversation'}
                  </Typography>
                </Box>
              </ListItem>

              <Box
                sx={{
                  paddingY: 1.5,
                  paddingRight: 2,
                }}
              >
                <ConversationActionsMenu
                  onArchive={() => handleArchive(interaction)}
                  onUpdatePinned={() => handleUpdatePinned(interaction)}
                  onRename={() => handleRename(interaction)}
                />
              </Box>
            </Stack>

            <Divider />
          </Fragment>
        ))}

        <Stack justifyContent={'center'} alignItems={'center'} paddingY={2}>
          {hasNextPage ? (
            <Button size={'small'} variant={'light'} onClick={handleLoadMore} loading={isFetching}>
              Load More
            </Button>
          ) : (
            <Typography variant={'small'}>There are no more conversations.</Typography>
          )}
        </Stack>
      </List>
    </Overlay>
  );
};

type ConversationActionsMenuProps = {
  onArchive?: () => void;
  onUpdatePinned?: () => void;
  onRename?: () => void;
};

const ConversationActionsMenu = ({ onArchive, onUpdatePinned, onRename }: ConversationActionsMenuProps) => {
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

  const handleUpdatePinned = useCallback(() => {
    onUpdatePinned?.();
    setAnchorEl(null);
  }, [onUpdatePinned]);

  const handleRename = useCallback(() => {
    onRename?.();
    setAnchorEl(null);
  }, [onRename]);

  return (
    <>
      <IconButton size={'small'} onClick={handleClickOptions}>
        <MoreVert fontSize={'small'} />
      </IconButton>

      <Menu id="conversation-history-actions-menu" anchorEl={anchorEl} open={open} onClose={handleClose}>
        <MenuItem onClick={handleRename}>
          <ListItemIcon sx={{}}>
            <DriveFileRenameOutline fontSize="small" />
          </ListItemIcon>

          <ListItemText>Rename</ListItemText>
        </MenuItem>

        <MenuItem onClick={handleUpdatePinned}>
          <ListItemIcon>
            <PushPin fontSize="small" />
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
