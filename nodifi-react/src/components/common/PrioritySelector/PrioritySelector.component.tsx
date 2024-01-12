import { Items, itemKeys } from '@/components';
import { DroppableContainer, Item, RootContainer } from '@/components/common/PrioritySelector/Components';
import type { DragOverEvent, DragStartEvent, UniqueIdentifier } from '@dnd-kit/core';
import {
  DndContext,
  DragEndEvent,
  DragOverlay,
  PointerSensor,
  closestCorners,
  useSensor,
  useSensors,
} from '@dnd-kit/core';
import { arrayMove } from '@dnd-kit/sortable';
import { Stack } from '@mui/material';
import { useCallback, useState } from 'react';

export const PrioritySelector = <T,>({ options }: { options: Items<T> }) => {
  const [itemCount] = useState(Object.keys(options.root).length);
  const [activeId, setActiveId] = useState<UniqueIdentifier | null>(null);
  const [items, setItems] = useState(options);

  const sensors = useSensors(
    useSensor(PointerSensor, {
      activationConstraint: {
        delay: 150,
        tolerance: 300,
      },
    })
  );

  const handleDragStart = useCallback((event: DragStartEvent) => {
    const activeId = event.active.id;

    setActiveId(activeId);
  }, []);

  const findContainer = useCallback(
    (id: UniqueIdentifier): keyof Items<T> | undefined => {
      if (id in items) {
        return id as keyof Items<T>;
      }

      return itemKeys(items).find((key) => items[key].some((item) => item.id === id));
    },
    [items]
  );

  const handleDragOver = useCallback(
    (event: DragOverEvent) => {
      const { active, over } = event;
      const activeId = active.id;
      const overId = over?.id;

      if (!overId) {
        return;
      }

      const activeContainer = findContainer(activeId);
      const overContainer = findContainer(overId);

      if (!activeContainer || !overContainer || activeContainer === overContainer) {
        return;
      }

      setItems((items) => {
        const activeItems = items[activeContainer];
        const overItems = items[overContainer];

        // Find the indexes for the items
        const activeIndex = activeItems?.findIndex((item) => item.id === activeId);
        const overIndex = overItems?.findIndex((item) => item.id === overId);
        let newIndex: number;

        if (overId in items) {
          newIndex = overItems.length + 1;
        } else {
          const isBelowOverItem =
            over &&
            active.rect.current.translated &&
            active.rect.current.translated.top > over.rect.top + over.rect.height;
          const modifier = isBelowOverItem ? 1 : 0;

          newIndex = overIndex >= 0 ? overIndex + modifier : overItems.length + 1;
        }

        return {
          ...items,
          [activeContainer]: items[activeContainer].filter((item) => item.id !== active.id),
          [overContainer]: [
            ...items[overContainer].slice(0, newIndex),
            items[activeContainer][activeIndex],
            ...items[overContainer].slice(newIndex, items[overContainer].length),
          ],
        };
      });
    },
    [findContainer]
  );

  const handleDragEnd = useCallback(
    (event: DragEndEvent) => {
      const { active, over } = event;
      const activeId = active.id;
      const overId = over?.id;

      if (!overId) {
        return;
      }

      const activeContainer = findContainer(activeId);
      const overContainer = findContainer(overId);

      if (!activeContainer || !overContainer || activeContainer !== overContainer) {
        return;
      }

      const activeIndex = items[activeContainer]?.findIndex((item) => item.id === activeId);
      const overIndex = items[overContainer].findIndex((item) => item.id === overId);

      if (activeIndex !== overIndex) {
        setItems((items) => ({
          ...items,
          [overContainer]: arrayMove(items[overContainer], activeIndex, overIndex),
        }));
      }

      setActiveId(null);
    },
    [findContainer, items]
  );

  return (
    <Stack flexDirection={'row'} spacing={2} padding={2} justifyContent={'stretch'}>
      <DndContext
        sensors={sensors}
        collisionDetection={closestCorners}
        onDragStart={handleDragStart}
        onDragOver={handleDragOver}
        onDragEnd={handleDragEnd}
      >
        <RootContainer containerId={'root'} items={items.root} setItems={setItems} itemCount={itemCount} />

        <DroppableContainer
          containerId={'container'}
          items={items.container}
          setItems={setItems}
          itemCount={itemCount}
        />

        <DragOverlay>{activeId ? <Item id={String(activeId)} overlay /> : null}</DragOverlay>
      </DndContext>
    </Stack>
  );
};
