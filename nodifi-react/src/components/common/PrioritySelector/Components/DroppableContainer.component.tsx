import { useDroppable } from '@dnd-kit/core';
import { SortableContext, verticalListSortingStrategy } from '@dnd-kit/sortable';
import { Box, Stack } from '@mui/material';
import { grey } from '@mui/material/colors';
import { ContainerProps } from '../PrioritySelector.types';
import { BackgroundContainer } from './BackgroundContainer.component';
import { Key } from './Key.component';
import { SortableItem } from './SortableItem.component';

const CONTAINER_HEIGHT = 271 as const;

export const DroppableContainer = <T,>({ containerId, items, setItems, itemCount }: ContainerProps<T>) => {
  const { setNodeRef } = useDroppable({
    id: containerId,
  });

  return (
    <Stack direction={'row'} width={'100%'} height={CONTAINER_HEIGHT}>
      <Key />

      <Box position={'relative'} width={'100%'}>
        <SortableContext id={containerId} items={items} strategy={verticalListSortingStrategy}>
          <BackgroundContainer itemCount={itemCount} />

          <Stack
            ref={setNodeRef}
            sx={{
              overflow: 'hidden',
              border: 1,
              borderColor: grey[300],
              height: '100%',
              width: '100%',
              borderTopRightRadius: 4,
              borderBottomRightRadius: 4,
            }}
          >
            {items.map((item) => (
              <SortableItem key={item.id} {...item} items={items} setItems={setItems} containerId={containerId} />
            ))}
          </Stack>
        </SortableContext>
      </Box>
    </Stack>
  );
};
