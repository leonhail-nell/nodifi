import { Dispatch, SetStateAction } from 'react';

export type Item<T> = {
  id: string;
  value: T;
};

export type Items<T> = {
  root: Item<T>[];
  container: Item<T>[];
};

export type ContainerProps<T> = {
  containerId: string;
  itemCount: number;
  items: Array<Item<T>>;
  setItems?: Dispatch<SetStateAction<Items<T>>>;
};

export interface ItemProps {
  id: string;
  isActive?: boolean;
  overlay?: boolean;
}

export type SortableItemProps<T> = Item<T> & {
  items: Item<T>[];
  setItems?: Dispatch<SetStateAction<Items<T>>>;
  containerId: string;
};

export const itemKeys = <I extends object>(items: I): (keyof I)[] => {
  return Object.keys(items) as (keyof I)[];
};
