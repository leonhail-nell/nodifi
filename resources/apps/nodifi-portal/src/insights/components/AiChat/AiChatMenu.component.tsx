import AddCommentOutlined from '@mui/icons-material/AddCommentOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import History from '@mui/icons-material/History';
import MenuIcon from '@mui/icons-material/Menu';
import Tune from '@mui/icons-material/Tune';
import { Button, ListItemIcon, ListItemText, Menu, MenuItem, Typography } from '@mui/material';
import { useFeatureAccess } from '@nodifi/ui';
import { MouseEvent, useCallback, useState } from 'react';

export type AiChatMenuProps = {
  onClickOptions?: () => void;
  onClickHistory?: () => void;
  onClickNewConversation?: () => void;
  onClickEditPrompt?: () => void;
};

export const AiChatMenu = ({
  onClickOptions,
  onClickHistory,
  onClickNewConversation,
  onClickEditPrompt,
}: AiChatMenuProps) => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const open = Boolean(anchorEl);
  const { isAccessible } = useFeatureAccess();

  const handleClickButton = useCallback((e: MouseEvent<HTMLButtonElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = (e: MouseEvent<HTMLButtonElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  };

  const handleClickOptions = useCallback(() => {
    onClickOptions?.();
    setAnchorEl(null);
  }, [onClickOptions]);

  const handleClickHistory = useCallback(() => {
    onClickHistory?.();
    setAnchorEl(null);
  }, [onClickHistory]);

  const handleClickNewConversation = useCallback(() => {
    onClickNewConversation?.();
    setAnchorEl(null);
  }, [onClickNewConversation]);

  const handleClickEditPrompt = useCallback(() => {
    onClickEditPrompt?.();
    setAnchorEl(null);
  }, [onClickEditPrompt]);

  return (
    <>
      <Button variant={'text'} endIcon={<MenuIcon />} onClick={handleClickButton}>
        Menu
      </Button>

      <Menu id="ai-chat-menu" anchorEl={anchorEl} open={open} onClose={handleClose}>
        <MenuItem onClick={handleClickNewConversation}>
          <ListItemIcon>
            <AddCommentOutlined fontSize="small" color={'info'} />
          </ListItemIcon>

          <ListItemText>
            <Typography color={'info'}>New Conversation</Typography>
          </ListItemText>
        </MenuItem>

        <MenuItem onClick={handleClickHistory}>
          <ListItemIcon>
            <History fontSize="small" />
          </ListItemIcon>

          <ListItemText>Conversation History</ListItemText>
        </MenuItem>

        {isAccessible('internalUserFeatures') && (
          <MenuItem onClick={handleClickEditPrompt}>
            <ListItemIcon>
              <EditOutlined fontSize="small" />
            </ListItemIcon>

            <ListItemText>Edit Prompt</ListItemText>
          </MenuItem>
        )}

        <MenuItem onClick={handleClickOptions}>
          <ListItemIcon>
            <Tune fontSize="small" />
          </ListItemIcon>

          <ListItemText>Options</ListItemText>
        </MenuItem>
      </Menu>
    </>
  );
};
