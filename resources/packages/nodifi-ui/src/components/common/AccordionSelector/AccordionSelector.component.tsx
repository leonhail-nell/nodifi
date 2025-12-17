import ChevronRight from '@mui/icons-material/ChevronRight';
import ExpandMore from '@mui/icons-material/ExpandMore';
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
import { memo, useCallback, useMemo, useState } from 'react';
import { ItemSelector, ItemSelectorProps } from '../ItemSelector.component';
import { Motion } from '../Motion';
import { AccordionSelectorSearch } from './AccordionSelectorSearch.component';

export interface AccordionSelectorProps<T> {
  items: AccordionSelectorItem<T>[];
  onClick?: (item: AccordionSelectorItem<T>) => void;
  collapsed?: boolean;
  noChildren?: boolean;
  search?: boolean;
}

export type AccordionSelectorItem<T> = {
  id: string;
  label: string;
  value: T;
  children?: AccordionSelectorItem<T>[];
};

const AccordionListItem = styled(ListItem, {
  shouldForwardProp: (prop) => prop !== 'noChildren' && prop !== 'isLast',
})<{ noChildren?: boolean; isLast?: boolean }>(({ noChildren, isLast, theme }) => ({
  backgroundColor: noChildren ? 'transparent' : theme.palette.grey[100],
  borderBottomStyle: 'solid',
  borderBottomWidth: 1,
  borderBottomColor: isLast ? 'transparent' : theme.palette.grey[300],
}));

export const AccordionSelector = <T,>({
  items,
  onClick,
  search = true,
  collapsed = false,
  noChildren = false,
}: AccordionSelectorProps<T>) => {
  const [openItems, setOpenItems] = useState<string[]>(collapsed ? [] : items.map((item) => item.id));
  const [filter, setFilter] = useState<string>('');

  const itemIcon = useCallback(
    (item: AccordionSelectorItem<T>) => {
      return item.children && !noChildren ? (
        <Motion key={item.id} type={'rotate'} animate={openItems.includes(item.id)}>
          <ExpandMore />
        </Motion>
      ) : (
        <ChevronRight />
      );
    },
    [openItems, noChildren]
  );

  const handleClickParent = useCallback(
    (item: AccordionSelectorItem<T>) => {
      if (!item.children || noChildren) {
        if (!onClick) return;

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
      if (!onClick) return;

      onClick(item);
    },
    [onClick]
  );

  const filterAccordionItems = useCallback(
    (items: AccordionSelectorItem<T>[], filterValue: string): AccordionSelectorItem<T>[] => {
      if (!filterValue) {
        return items;
      }

      return items
        .filter((item) => {
          const itemMatches = item.label.toLocaleLowerCase().includes(filterValue.toLocaleLowerCase());
          const childrenMatch = item.children && filterAccordionItems(item.children, filterValue).length > 0;
          return itemMatches || childrenMatch;
        })
        .map((item) => {
          return {
            ...item,
            children: item.children ? filterAccordionItems(item.children, filterValue) : undefined,
          };
        })
        .flatMap((item) => (item.children ? item.children : item));
    },
    []
  );

  const filteredItems = useMemo(() => filterAccordionItems(items, filter), [items, filter, filterAccordionItems]);

  const SearchResults = memo(({ items, onClick }: ItemSelectorProps<T>) => {
    return items.length > 0 ? (
      <ItemSelector items={items} onClick={onClick} />
    ) : (
      <Box paddingX={2} paddingY={1.5}>
        <Typography>No results to display</Typography>
      </Box>
    );
  });

  return (
    <>
      {search && <AccordionSelectorSearch onChange={(e) => setFilter(e.target.value)} />}
      {filter.length > 0 ? (
        <SearchResults items={filteredItems} onClick={onClick} />
      ) : (
        <List data-testid={'type-selector'}>
          {filteredItems.map((item) => (
            <Box key={item.id} marginBottom={noChildren ? 0 : 1.5}>
              <AccordionListItem disablePadding noChildren={noChildren}>
                <ListItemButton sx={{ padding: 1.5 }} onClick={() => handleClickParent(item)}>
                  <ListItemText>
                    <Typography lineHeight={1} variant={noChildren ? 'body1' : 'body2'}>
                      {item.label}
                    </Typography>
                  </ListItemText>
                  <ListItemIcon sx={{ justifyContent: 'flex-end' }}>{itemIcon(item)}</ListItemIcon>
                </ListItemButton>
              </AccordionListItem>
              {item.children && !noChildren && (
                <Collapse in={openItems.includes(item.id)} timeout={500}>
                  <List component="div" disablePadding data-testid={`${item.label}-type-selector-collapse`}>
                    {item.children?.map((child, childIndex) => (
                      <AccordionListItem
                        key={child.id}
                        disablePadding
                        noChildren
                        isLast={childIndex === item.children!.length - 1}
                      >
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
                      </AccordionListItem>
                    ))}
                  </List>
                </Collapse>
              )}
            </Box>
          ))}
        </List>
      )}
    </>
  );
};
