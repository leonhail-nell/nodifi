import { useSortable } from '@dnd-kit/sortable';
import { Box, FormLabel } from '@mui/material';
import { grey } from '@mui/material/colors';
import { useCallback, useMemo } from 'react';
import { ITEM_HEIGHT, ItemProps, SortableItemProps } from './PrioritySelector.component';

export const Item = ({ id, isActive, overlay = false }: ItemProps) => {
  const bgColor = useMemo(() => (isActive ? grey[400] : 'white'), [isActive]);

  return (
    <Box
      sx={{
        cursor: overlay ? 'grabbing' : 'grab',
        borderCollapse: 'collapse',
        outline: 1,
        outlineColor: grey[300],
        width: '100%',
        display: 'flex',
        flexDirection: 'column',
        bgcolor: bgColor,
        padding: 2,
        height: ITEM_HEIGHT,
      }}
    >
      <FormLabel sx={{ cursor: 'inherit' }}>{isActive ? '\u00a0' : id}</FormLabel>
    </Box>
  );
};

export const SortableItem = <T,>({ id, items, setItems, containerId }: SortableItemProps<T>) => {
  const { attributes, listeners, setNodeRef, transform, transition, active } = useSortable({ id });

  const style = {
    transform: transform
      ? `translate3d(${transform.x}px, ${Math.round(transform.y)}px, 0) scaleX(${transform.scaleX})`
      : '',
    transition,
  };

  const handleClick = useCallback(
    (id: string) => {
      const item = items.find((i) => i.id === id);

      if (containerId === 'root') {
        if (item) {
          setItems?.((items) => ({
            root: items.root.filter((item) => item.id !== id),
            container: [...items.container, item],
          }));

          return;
        }
      }

      if (containerId === 'container') {
        if (item) {
          setItems?.((items) => ({
            root: [...items.root, item],
            container: items.container.filter((item) => item.id !== id),
          }));

          return;
        }
      }
    },
    [containerId, items, setItems]
  );

  return (
    <div
      ref={setNodeRef}
      style={style}
      {...attributes}
      {...listeners}
      onClick={() => handleClick(id)}
      data-testid={`${containerId}-${id}`}
    >
      <Item id={id} isActive={active?.id === id} />
    </div>
  );
};
