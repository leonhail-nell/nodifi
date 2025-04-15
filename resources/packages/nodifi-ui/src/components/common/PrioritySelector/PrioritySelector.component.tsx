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
import { Stack, Typography } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useState } from 'react';
import { DroppableContainer } from './DroppableContainer.component';
import { RootContainer } from './RootContainer.component';
import { Item } from './SortableItem.component';

export const CONTAINER_HEIGHT = 271 as const;
export const ITEM_HEIGHT = 54 as const;

export interface PrioritySelectorProps<T> {
  onChange?: (values: SelectorItem<T>[]) => void;
  rootLabel?: string;
  containerLabel?: string;
  options: Items<T>;
}

export type SelectorItem<T> = {
  id: string;
  value: T;
};

export type Items<T> = {
  root: SelectorItem<T>[];
  container: SelectorItem<T>[];
};

export type ContainerProps<T> = {
  containerId: string;
  itemCount: number;
  items: Array<SelectorItem<T>>;
  setItems?: Dispatch<SetStateAction<Items<T>>>;
};

export interface ItemProps {
  id: string;
  isActive?: boolean;
  overlay?: boolean;
}

export type SortableItemProps<T> = SelectorItem<T> & {
  items: SelectorItem<T>[];
  setItems?: Dispatch<SetStateAction<Items<T>>>;
  containerId: string;
};

export const itemKeys = <I extends object>(items: I): (keyof I)[] => {
  return Object.keys(items) as (keyof I)[];
};

export const PrioritySelector = <T,>({ onChange, rootLabel, containerLabel, options }: PrioritySelectorProps<T>) => {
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

      return itemKeys(items).find((key) => typeof items[key] !== 'string' && items[key].some((item) => item.id === id));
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

  useEffect(() => {
    if (onChange) {
      onChange(items.container);
    }
  }, [items, onChange]);

  return (
    <Stack flexDirection={'row'} spacing={3} justifyContent={'stretch'}>
      <DndContext
        sensors={sensors}
        collisionDetection={closestCorners}
        onDragStart={handleDragStart}
        onDragOver={handleDragOver}
        onDragEnd={handleDragEnd}
      >
        <Stack width={1} spacing={1}>
          {rootLabel && <Typography variant="label">{rootLabel}</Typography>}

          <RootContainer containerId={'root'} items={items.root} setItems={setItems} itemCount={itemCount} />
        </Stack>

        <Stack width={1} spacing={1}>
          {containerLabel && <Typography variant="label">{containerLabel}</Typography>}

          <DroppableContainer
            containerId={'container'}
            items={items.container}
            setItems={setItems}
            itemCount={itemCount}
          />
        </Stack>

        <DragOverlay>{activeId ? <Item id={String(activeId)} overlay /> : null}</DragOverlay>
      </DndContext>
    </Stack>
  );
};
