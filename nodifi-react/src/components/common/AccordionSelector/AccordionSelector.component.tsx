import { AccordionSelectorItem, AccordionSelectorProps } from '@/components';
import { ChevronRight, ExpandMore } from '@mui/icons-material';
import {
  Box,
  Collapse,
  List,
  ListItem,
  ListItemButton,
  ListItemIcon,
  ListItemText,
  Typography,
  styled,
} from '@mui/material';
import { isFunction } from 'lodash';
import { useCallback, useState } from 'react';

const StyledListItem = styled(ListItem, {
  shouldForwardProp: (prop) => prop !== 'noChildren',
})<{ noChildren?: boolean }>(({ noChildren, theme }) => ({
  backgroundColor: noChildren ? 'transparent' : theme.palette.grey[100],
  borderBottomStyle: 'solid',
  borderBottomWidth: 1,
  borderBottomColor: theme.palette.grey[300],
}));

export const AccordionSelector = <T,>({
  items,
  onClick,
  collapsed = false,
  noChildren = false,
}: AccordionSelectorProps<T>) => {
  const [openItems, setOpenItems] = useState<(string | number)[]>(collapsed ? [] : items.map((item) => item.id));

  const itemIcon = useCallback(
    (item: AccordionSelectorItem<T>) => {
      return item.children && !noChildren ? (
        <ExpandMore
          sx={(theme) => ({
            transition: theme.transitions.create(['background-color', 'transform'], {
              duration: theme.transitions.duration.shorter,
              easing: theme.transitions.easing.easeInOut,
            }),
            transform: openItems.includes(item.id) ? 'rotate(-180deg)' : 'rotate(0deg)',
          })}
        />
      ) : (
        <ChevronRight />
      );
    },
    [openItems, noChildren]
  );

  const handleClickParent = useCallback(
    (item: AccordionSelectorItem<T>) => {
      if (!item.children || noChildren) {
        if (!isFunction(onClick)) return;

        onClick(item);
      }

      if (openItems.includes(item.id)) {
        setOpenItems(openItems.filter((id) => id !== item.id));
        return;
      }

      setOpenItems([...openItems, item.id]);
    },
    [setOpenItems, openItems, onClick, noChildren]
  );

  const handleClickChild = useCallback(
    (item: AccordionSelectorItem<T>) => {
      if (!isFunction(onClick)) return;

      onClick(item);
    },
    [onClick]
  );

  return (
    <List>
      {items.map((item) => (
        <Box key={item.id} marginBottom={1.5}>
          <StyledListItem disablePadding noChildren={noChildren}>
            <ListItemButton sx={{ padding: 1.5 }} onClick={() => handleClickParent(item)}>
              <ListItemText>
                <Typography lineHeight={1} variant={'body2'}>
                  {item.label}
                </Typography>
              </ListItemText>
              <ListItemIcon sx={{ justifyContent: 'flex-end' }}>{itemIcon(item)}</ListItemIcon>
            </ListItemButton>
          </StyledListItem>
          {item.children && !noChildren && (
            <Collapse in={openItems.includes(item.id)} timeout={500}>
              <List component="div" disablePadding>
                {item.children?.map((child) => (
                  <StyledListItem key={child.id} disablePadding noChildren>
                    <ListItemButton sx={{ padding: 1.5 }} onClick={() => handleClickChild(child)}>
                      <ListItemText>
                        <Typography lineHeight={1} variant={'body1'}>
                          {child.label}
                        </Typography>
                      </ListItemText>
                      <ListItemIcon sx={{ justifyContent: 'flex-end' }}>
                        <ChevronRight />
                      </ListItemIcon>
                    </ListItemButton>
                  </StyledListItem>
                ))}
              </List>
            </Collapse>
          )}
        </Box>
      ))}
    </List>
  );
};
