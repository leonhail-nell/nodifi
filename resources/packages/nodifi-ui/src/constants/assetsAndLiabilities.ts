import { AccordionSelectorItem } from '@/components';

export const AssetsAndLiabilitiesTypes: AccordionSelectorItem<string>[] = [
  {
    id: 'asset',
    label: 'Asset',
    value: '10-1',
    children: [
      {
        id: 'cash-in-bank',
        label: 'Cash in Bank',
        value: '10-2',
        children: [
          {
            id: 'business-account',
            label: 'Business Account',
            value: '10-3',
          },
          {
            id: 'personal-account',
            label: 'Personal Account',
            value: '10-4',
          },
          {
            id: 'term-deposit',
            label: 'Term Deposit',
            value: '10-5',
          },
        ],
      },
      {
        id: 'home-contents',
        label: 'Home Contents',
        value: '0-0',
      },
      {
        id: 'other-investment',
        label: 'Other Investment',
        value: '10-7',
        children: [
          {
            id: 'business-equity',
            label: 'Business Equity',
            value: '10-8',
          },
          {
            id: 'goodwill-of-business',
            label: 'Goodwill of Business',
            value: '10-9',
          },
          {
            id: 'managed-funds',
            label: 'Managed Funds',
            value: '10-10',
          },
          {
            id: 'shares',
            label: 'Shares',
            value: '10-11',
          },
          {
            id: 'superannuation',
            label: 'Superannuation',
            value: '10-12',
          },
        ],
      },
      {
        id: 'property-owner-occupied',
        label: 'Property - Owner Occupied',
        value: '10-15',
      },
      {
        id: 'property-investment',
        label: 'Property - Investment',
        value: '10-13',
      },
      {
        id: 'stock-and-equipment',
        label: 'Stock & Equipment',
        value: '10-17',
        children: [
          {
            id: 'equipment',
            label: 'Equipment',
            value: '10-18',
          },
          {
            id: 'machinery',
            label: 'Machinery',
            value: '10-19',
          },
          {
            id: 'stock',
            label: 'Stock',
            value: '10-17',
          },
          {
            id: 'tools-of-trade',
            label: 'Tools of Trade',
            value: '10-31',
          },
        ],
      },
      {
        id: 'vehicle-motor',
        label: 'Vehicle - Motor',
        value: '10-32',
        children: [],
      },
      {
        id: 'vehicle-other',
        label: 'Vehicle - Other',
        value: '10-34',
        children: [
          {
            id: 'boat',
            label: 'Boat',
            value: '10-35',
          },
          {
            id: 'camper-trailer',
            label: 'Camper Trailer',
            value: '10-36',
          },
          {
            id: 'caravan',
            label: 'Caravan',
            value: '10-37',
          },
          {
            id: 'heavy-vehicles',
            label: 'Heavy Vehicles',
            value: '10-38',
          },
          {
            id: 'motorbike',
            label: 'Motor Bike',
            value: '10-44',
          },
          {
            id: 'other-vehicle',
            label: 'Other Vehicle',
            value: '10-45',
          },
          {
            id: 'jetski',
            label: 'Jetski',
            value: '10-46',
          },
          {
            id: 'motor-home',
            label: 'Motor Home',
            value: '10-47',
          },
          {
            id: 'light-trailer',
            label: 'Light Trailer',
            value: '10-48',
          },
          {
            id: 'horse-float',
            label: 'Horse Float',
            value: '10-49',
          },
        ],
      },
    ],
  },
  {
    id: 'secured-liability',
    label: 'Secured Liability',
    value: '0-0',
    children: [
      {
        id: 'loan-real-estate',
        label: 'Loan - Real Estate',
        value: '13-38',
        children: [
          {
            id: 'line-of-credit-secured',
            label: 'Line of Credit - Secured',
            value: '13-19',
            children: [
              {
                id: 'investment-property',
                label: 'Investment Property',
                value: '10-14',
              },
              {
                id: 'owner-occupied',
                label: 'Owner Occupied',
                value: '10-16',
              },
            ],
          },
          {
            id: 'mortgage-investment',
            label: 'Mortgage - Investment',
            value: '13-20',
          },
          {
            id: 'loan-asset',
            label: 'Loan - Asset',
            value: '13-8',
          },
        ],
      },
      {
        id: 'loan-asset',
        label: 'Loan - Asset',
        value: '13-8',
        children: [
          {
            id: 'novated-lease',
            label: 'Novated Lease',
            value: '13-10',
          },
          {
            id: 'other-asset-loan',
            label: 'Other Asset Loan',
            value: '13-11',
            children: [
              {
                id: 'vehicle-other',
                label: 'Vehicle - Other',
                value: '10-34',
                children: [
                  {
                    id: 'boat',
                    label: 'Boat',
                    value: '10-35',
                  },
                  {
                    id: 'camper-trailer',
                    label: 'Camper Trailer',
                    value: '10-36',
                  },
                  {
                    id: 'caravan',
                    label: 'Caravan',
                    value: '10-37',
                  },
                  {
                    id: 'heavy-vehicles',
                    label: 'Heavy Vehicles',
                    value: '10-38',
                  },
                  {
                    id: 'motorbike',
                    label: 'Motor Bike',
                    value: '10-44',
                  },
                  {
                    id: 'other-vehicle',
                    label: 'Other Vehicle',
                    value: '10-45',
                  },
                  {
                    id: 'jetski',
                    label: 'Jetski',
                    value: '10-46',
                  },
                  {
                    id: 'motor-home',
                    label: 'Motor Home',
                    value: '10-47',
                  },
                  {
                    id: 'light-trailer',
                    label: 'Light Trailer',
                    value: '10-48',
                  },
                  {
                    id: 'horse-float',
                    label: 'Horse Float',
                    value: '10-49',
                  },
                ],
              },
              {
                id: 'stock-and-equipment',
                label: 'Stock & Equipment',
                value: '10-17',
                children: [
                  {
                    id: 'equipment',
                    label: 'Equipment',
                    value: '10-18',
                  },
                  {
                    id: 'machinery',
                    label: 'Machinery',
                    value: '10-27',
                  },
                  {
                    id: 'stock',
                    label: 'Stock',
                    value: '10-30',
                  },
                  {
                    id: 'tools-of-trade',
                    label: 'Tools of Trade',
                    value: '10-31',
                  },
                ],
              },
              {
                id: 'machinery',
                label: 'Machinery',
                value: '10-27',
                children: [
                  {
                    id: 'agricultural-machinery',
                    label: 'Agricultural Machinery',
                    value: '10-28',
                  },
                  {
                    id: 'yellows-goods',
                    label: 'Yellow Goods',
                    value: '10-29',
                  },
                ],
              },
            ],
          },
          {
            id: 'car-loan',
            label: 'Car Loan',
            value: '13-9',
          },
        ],
      },
    ],
  },
  {
    id: 'unsecured-liability',
    label: 'Unsecured Liability',
    value: '13-1',
    children: [
      {
        id: 'cards-and-credit',
        label: 'Cards & Credit',
        value: '13-2',
        children: [
          {
            id: 'credit-card',
            label: 'Credit Card',
            value: '13-2',
          },
          {
            id: 'fuel-card',
            label: 'Fuel Card',
            value: '13-4',
          },
          {
            id: 'line-of-credit',
            label: 'Line of Credit - Unsecured',
            value: '13-5',
          },
          {
            id: 'overdraft',
            label: 'Overdraft',
            value: '13-6',
          },
          {
            id: 'store-card',
            label: 'Store Card',
            value: '13-7',
          },
        ],
      },
      {
        id: 'loan-other',
        label: 'Loan - Other',
        value: '13-12',
        children: [
          {
            id: 'interest-free-non-card',
            label: 'Interest-Free (non-card)',
            value: '13-13',
          },
          {
            id: 'loan-as-guarantor',
            label: 'Loan as Guarantor',
            value: '13-14',
          },
          {
            id: 'other-loan',
            label: 'Other Loan',
            value: '13-15',
          },
          {
            id: 'pay-day-loan',
            label: 'Pay-Day Loan',
            value: '13-16',
          },
          {
            id: 'unsecured-personal-loan',
            label: 'Unsecured Personal Loan',
            value: '13-17',
          },
        ],
      },
      {
        id: 'other-liability',
        label: 'Other Liability',
        value: '13-22',
        children: [
          {
            id: 'hecs-helps',
            label: 'HECS-HELP',
            value: '13-23',
          },
          {
            id: 'outstanding-taxation',
            label: 'Outstanding Taxation',
            value: '13-25',
          },
          {
            id: 'other-liability',
            label: 'Other Liability',
            value: '13-24',
          },
        ],
      },
    ],
  },
];
