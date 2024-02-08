import { AccordionSelectorItem } from '@/components';
import { describe, expect, it } from 'vitest';
import { filterAccordionItems } from './../common/filterAccordionItems';

const items: AccordionSelectorItem<number>[] = [
  {
    id: '1',
    label: 'Motor Vehicle',
    value: 1,
  },
  {
    id: '2',
    label: 'Leisure Goods',
    value: 1,
    children: [
      {
        id: '2-1',
        label: 'Boat Moored',
        value: 1,
      },
      {
        id: '2-2',
        label: 'Jetski',
        value: 1,
      },
    ],
  },
  {
    id: '3',
    label: 'Agricultural Machinery',
    value: 1,
  },
  {
    id: '4',
    label: 'Heavy Vehicles',
    value: 1,
    children: [
      {
        id: '4-1',
        label: 'Bus',
        value: 1,
      },
      {
        id: '4-2',
        label: 'Prime Mover',
        value: 1,
      },
    ],
  },
];

describe('filterAccordionItems function', () => {
  it('should return all items when filter value is empty', () => {
    expect(filterAccordionItems(items, '')).toEqual(items);
  });

  it('should return only items that match the filter value', () => {
    expect(filterAccordionItems(items, 'motor')).toEqual([
      {
        id: '1',
        label: 'Motor Vehicle',
        value: 1,
      },
    ]);
  });

  it('should be case insensitive', () => {
    expect(filterAccordionItems(items, 'motor')).toEqual([
      {
        id: '1',
        label: 'Motor Vehicle',
        value: 1,
      },
    ]);
  });

  it('should return only the children that match the filter value', () => {
    expect(filterAccordionItems(items, 'jetski')).toEqual([
      {
        id: '2-2',
        label: 'Jetski',
        value: 1,
      },
    ]);
  });

  it('should return items and children that match the filter value', () => {
    expect(new Set(filterAccordionItems(items, 'mo'))).toEqual(
      new Set([
        {
          id: '2-1',
          label: 'Boat Moored',
          value: 1,
          children: undefined,
        },
        {
          id: '1',
          label: 'Motor Vehicle',
          value: 1,
          children: undefined,
        },
        {
          id: '4-2',
          label: 'Prime Mover',
          value: 1,
          children: undefined,
        },
      ])
    );
  });

  it('should return an empty array with no match', () => {
    expect(filterAccordionItems(items, 'zzz')).toEqual([]);
  });
});
