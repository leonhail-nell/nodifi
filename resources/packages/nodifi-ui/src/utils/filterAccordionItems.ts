import { AccordionSelectorItem } from '../components';

/**
 * Returns filtered items based on the filter value in a flat structure.
 * @example
 * // returns [{ label: 'Bar' }]
 * filterItems([{ label: 'foo' }, { label: 'Bar' }], 'b');
 * @example
 * // returns [{ label: 'Foo' }, { label: 'oop' }]
 * filterItems([{ label: 'Foo' }, { label: 'Boo', children: [{ label: 'oop' }] }, { label: 'Zed' }], 'o');
 */
export const filterAccordionItems = <T>(
  items: AccordionSelectorItem<T>[],
  filterValue: string
): AccordionSelectorItem<T>[] => {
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
};
