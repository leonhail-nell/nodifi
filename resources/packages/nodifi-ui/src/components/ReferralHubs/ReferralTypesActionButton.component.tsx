import { Checkbox, ListItemIcon, ListItemText, Menu, MenuItem, MenuList, Stack } from '@mui/material';
import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import { MouseEvent, useCallback, useState } from 'react';
import { ReferralTypesMenuOptions } from '../../constants';
import { MenuToggleButton } from '../common/MenuToggleButton.component';

export const ReferralTypesActionButton = ({
  onChange,
}: {
  onChange: (data: TypeOfEnumsReferralHubsReferralHubLoanType[]) => void;
}) => {
  const [selectedTypes, setSelectedTypes] = useState<TypeOfEnumsReferralHubsReferralHubLoanType[]>([]);
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      e.stopPropagation();
      onChange(selectedTypes);
      setAnchorEl(null);
    },
    [selectedTypes, onChange]
  );

  return (
    <Stack>
      <MenuToggleButton
        variant={'light'}
        sx={(theme) => ({
          padding: theme.spacing(1),
          backgroundColor: selectedTypes.length ? theme.palette.success.lighter : theme.palette.grey[100],
          color: selectedTypes.length ? theme.palette.success.main : theme.palette.text.primary,
          ':hover': {
            backgroundColor: theme.palette.success.lighter,
          },
        })}
        onClick={handleOpenMenu}
        data={selectedTypes}
      />

      <Menu
        anchorEl={anchorEl}
        open={Boolean(anchorEl)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 250,
            },
          },
        }}
      >
        <MenuList>
          {ReferralTypesMenuOptions.map((option) => (
            <MenuItem
              key={option.label}
              onClick={() =>
                setSelectedTypes((prevSelectedTypes) =>
                  prevSelectedTypes.includes(option.value)
                    ? prevSelectedTypes.filter((prev) => prev !== option.value)
                    : [...prevSelectedTypes, option.value]
                )
              }
            >
              <ListItemIcon>
                <Checkbox checked={selectedTypes.includes(option.value)} />
              </ListItemIcon>
              <ListItemText>{option.label}</ListItemText>
            </MenuItem>
          ))}
        </MenuList>
      </Menu>
    </Stack>
  );
};
