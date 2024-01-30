export interface ItemSelectorProps<T> {
  items: ItemSelectorItem<T>[];
  onClick?: (item: ItemSelectorItem<T>) => void;
}

export type ItemSelectorItem<T> = {
  id: string;
  label: string;
  value: T;
};
