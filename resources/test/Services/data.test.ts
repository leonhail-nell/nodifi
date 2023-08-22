import { parseAssetsData } from '@/Services/data';
import { describe, expect, test } from 'vitest';

type ParseAssetsData =
  | (App.Data.Applications.PersonData & {
      assets: App.Data.Applications.AssetData[];
      liabilities: App.Data.Applications.LiabilityData[];
      expenses: App.Data.Applications.ExpenseData[];
    })
  | (App.Data.Applications.ApplicationData & {
      assets: App.Data.Applications.AssetData[];
      liabilities: App.Data.Applications.LiabilityData[];
      expenses: App.Data.Applications.ExpenseData[];
    });

describe('parseAssetsData', () => {
  test('will parse application data', () => {
    expect(parseAssetsData(ApplicationData)).toStrictEqual(ExpectedData);
  });
});

const ApplicationData = {
  assets: [
    {
      kind: { id: '10-14' },
      value: { value: '599000.00' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '99000.00' },
      monthlyExpense: { value: '2000.00' },
    },
    {
      kind: { id: '10-4' },
      value: { value: '199000.00' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '0.00' },
      monthlyExpense: { value: '0.00' },
    },
  ],
  liabilities: [
    {
      kind: { id: '13-20' },
      amountFinanced: { value: '499000.00' },
      amountOwing: { value: '99000.00' },
    },
    {
      kind: { id: '13-3' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '1500.00' },
    },
  ],
  expenses: [
    {
      kind: { id: '11-30' },
      amount: { value: '2000.00' },
      amountFinanced: { value: '499000.00' },
      amountOwing: { value: '99000.00' },
    },
    {
      kind: { id: '11-11' },
      amount: { value: '2000.00' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '1500.00' },
    },
    {
      kind: { id: '11-8' },
      amount: { value: '2000.00' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '0.00' },
    },
    {
      kind: { id: '11-16' },
      amount: { value: '100.00' },
      amountFinanced: { value: '0.00' },
      amountOwing: { value: '0.00' },
    },
  ],
} as ParseAssetsData;

const ExpectedData = [
  {
    id: 0,
    title: 'Property',
    value: 599000,
    financed: 0,
    owing: 99000,
    items: [
      {
        kind: {
          id: '10-14',
        },
        value: {
          value: '599000.00',
        },
        amountFinanced: {
          value: '0.00',
        },
        amountOwing: {
          value: '99000.00',
        },
        monthlyExpense: {
          value: '2000.00',
        },
      },
    ],
  },
  {
    id: 1,
    title: 'Motor Vehicle',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 2,
    title: 'Lesiure Assets',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 3,
    title: 'Heavy Vehicles',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 4,
    title: 'Cash in Bank',
    value: 199000,
    financed: 0,
    owing: 0,
    items: [
      {
        kind: {
          id: '10-4',
        },
        value: {
          value: '199000.00',
        },
        amountFinanced: {
          value: '0.00',
        },
        amountOwing: {
          value: '0.00',
        },
        monthlyExpense: {
          value: '0.00',
        },
      },
    ],
  },
  {
    id: 5,
    title: 'Investments',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 6,
    title: 'Cards + Credit',
    value: 0,
    financed: 0,
    owing: 1500,
    items: [
      {
        kind: {
          id: '13-3',
        },
        amountFinanced: {
          value: '0.00',
        },
        amountOwing: {
          value: '1500.00',
        },
      },
    ],
  },
  {
    id: 7,
    title: 'Other Unsecured Loans',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 8,
    title: 'Stock & Equipment',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 9,
    title: 'Other Liabilities',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
  {
    id: 10,
    title: 'Accommodation Expenses',
    value: 2000,
    financed: 0,
    owing: 0,
    items: [
      {
        kind: {
          id: '11-8',
        },
        amount: {
          value: '2000.00',
        },
        amountFinanced: {
          value: '0.00',
        },
        amountOwing: {
          value: '0.00',
        },
      },
    ],
  },
  {
    id: 11,
    title: 'Home Contents',
    value: 0,
    financed: 0,
    owing: 0,
    items: [],
  },
];
