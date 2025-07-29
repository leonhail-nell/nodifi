import ChevronRight from '@mui/icons-material/ChevronRight';
import { Box, Divider, ListItem, ListItemButton, ListItemIcon, ListItemText, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';

export interface ItemSelectorProps<T> {
  items: ItemSelectorItem<T>[];
  onClick?: (item: ItemSelectorItem<T>) => void;
}

export type ItemSelectorItem<T> = {
  id: string;
  label: string;
  value: T;
  disabled?: boolean;
};

export const ItemSelector = <T,>({ items, onClick }: ItemSelectorProps<T>) => {
  const handleClickItem = useCallback(
    (item: ItemSelectorItem<T>) => {
      if (!onClick) return;

      onClick(item);
    },
    [onClick]
  );

  return (
    <Stack divider={<Divider />} data-testid={'type-selector'}>
      {items.map((item) => (
        <Box key={item.id}>
          <ListItem disablePadding>
            <ListItemButton
              sx={{ paddingY: 1.5, paddingX: 2.5 }}
              onClick={() => handleClickItem(item)}
              disabled={item.disabled}
            >
              <ListItemText>
                <Typography lineHeight={1}>{item.label}</Typography>
              </ListItemText>
              <ListItemIcon sx={{ justifyContent: 'flex-end' }}>
                <ChevronRight />
              </ListItemIcon>
            </ListItemButton>
          </ListItem>
        </Box>
      ))}
    </Stack>
  );
};
