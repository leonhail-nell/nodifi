export interface AccordionSelectorProps<T> {
  items: AccordionSelectorItem<T>[];
  onClick?: (item: AccordionSelectorItem<T>) => void;
  collapsed?: boolean;
  noChildren?: boolean;
}

export type AccordionSelectorItem<T> = {
  id: string | number;
  label: string;
  value?: T;
  children?: AccordionSelectorItem<T>[];
};
