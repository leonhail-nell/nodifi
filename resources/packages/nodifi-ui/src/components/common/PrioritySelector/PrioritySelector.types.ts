import { Dispatch, SetStateAction } from 'react';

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
