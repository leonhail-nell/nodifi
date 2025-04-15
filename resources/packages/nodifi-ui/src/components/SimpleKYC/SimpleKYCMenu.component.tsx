import MoreVert from '@mui/icons-material/MoreVert';
import { Box, IconButton, ListItemText, Menu, MenuItem, MenuList } from '@mui/material';
import { MouseEvent, useCallback, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useSimpleKYCContext } from '../../providers/SimpleKYCProvider';
import { SimpleKYCData } from '../../types';

interface SimpleKYCMenuProps {
  data: SimpleKYCData;
  onGenerate: (entity: SimpleKYCData) => void;
}

export const SimpleKYCMenu = ({ data, onGenerate }: SimpleKYCMenuProps) => {
  const { setSelectedEntity } = useSimpleKYCContext();
  const navigate = useNavigate();

  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleClick = useCallback((e: MouseEvent<HTMLElement>) => {
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback(() => {
    setAnchorEl(null);
  }, []);

  const handleClickView = useCallback(() => {
    setSelectedEntity(data);
    navigate(`/simplekyc/tree-view/${data.id}`);
    handleClose();
  }, [data, handleClose, setSelectedEntity, navigate]);

  const handleClickDownload = useCallback(() => {
    handleClose();
  }, [handleClose]);

  const handleClickGenerateApp = useCallback(() => {
    onGenerate(data);
    handleClose();
  }, [onGenerate, data, handleClose]);

  return (
    <>
      <Box>
        <IconButton sx={{ p: 0 }} onClick={handleClick} size="small">
          <MoreVert />
        </IconButton>
      </Box>
      <Menu
        anchorEl={anchorEl}
        open={Boolean(anchorEl)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 260,
            },
          },
        }}
        anchorOrigin={{
          vertical: 'top',
          horizontal: 'right',
        }}
        transformOrigin={{
          vertical: 'top',
          horizontal: 'right',
        }}
      >
        <MenuList>
          <MenuItem onClick={handleClickView} disabled={!data.status.final}>
            <ListItemText>View</ListItemText>
          </MenuItem>
          <MenuItem
            disabled={!data.links.pdf}
            component="a"
            href={data.links.pdf}
            target="_blank"
            onClick={handleClickDownload}
          >
            <ListItemText>Download</ListItemText>
          </MenuItem>
          <MenuItem onClick={handleClickGenerateApp} disabled={!data.status.final}>
            <ListItemText>Generate Application</ListItemText>
          </MenuItem>
        </MenuList>
      </Menu>
    </>
  );
};
