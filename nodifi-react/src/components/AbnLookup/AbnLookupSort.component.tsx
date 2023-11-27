import { Box, Button, Menu, MenuItem } from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useRef, useState } from 'react';
import { AbnLookupProps } from './AbnLookupSort.types';

export const AbnLookupSort = ({ value, items, onChange }: AbnLookupProps): ReactElement => {
  const showMenu = useRef(false);
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleClick = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showMenu.current = true;
  }, []);

  const handleClose = useCallback(() => {
    showMenu.current = false;
    setAnchorEl(null);
  }, []);

  const handleSelect = useCallback(
    (value: string): void => {
      onChange(value);
      handleClose();
    },
    [onChange, handleClose]
  );

  return (
    <Box>
      <Button
        id="menu-button"
        aria-controls={showMenu.current ? 'menu' : undefined}
        aria-haspopup="true"
        aria-expanded={showMenu.current ? 'true' : undefined}
        sx={{ textTransform: 'none' }}
        onClick={handleClick}
      >
        {items?.find((item) => item.value === value)?.text}
      </Button>
      <Menu
        id="menu"
        aria-labelledby="menu-button"
        anchorEl={anchorEl}
        open={showMenu.current}
        onClose={handleClose}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'left',
        }}
        transformOrigin={{
          vertical: 'top',
          horizontal: 'left',
        }}
        sx={{
          '& > .MuiPaper-root': {
            minWidth: '216px',
          },
        }}
      >
        {items &&
          items.map((item) => (
            <MenuItem
              onClick={() => handleSelect(item.value)}
              key={item.id}
              sx={(theme) => ({
                backgroundColor: item.value === value ? theme.palette.grey['100'] : 'none',
                color: item.value === value ? '#C7B54F' : 'none',
              })}
            >
              {item.text}
            </MenuItem>
          ))}
      </Menu>
    </Box>
  );
};
