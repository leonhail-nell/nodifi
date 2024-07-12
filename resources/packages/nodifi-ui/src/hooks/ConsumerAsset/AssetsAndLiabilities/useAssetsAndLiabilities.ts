import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

const mockAssetsAndLiabilitiesIndexData: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexData = {
  household: {
    id: 'household',
    name: '',
    kind: {
      name: '',
      id: '',
    },
    totals: {
      assetValue: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1000.00',
        currency: '$1,000.00',
      },
    },
    property: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'Motor Vehicle',
          details2: '16 Wicklow Avenue, Croydon South, VIC, Australia, 5000',
          details3: 'Lender A',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
            {
              id: '2',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: false,
        },
      ],
    },
    vehicles: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: false,
        },
      ],
    },
    cashInBank: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
            {
              lender: 'Lender B',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: true,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: false,
        },
      ],
    },
    otherInvestments: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    cardsAndCredit: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherLoans: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherLiabilities: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    homeContents: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
  },
  primary: {
    id: '196128085350408192',
    name: '',
    kind: {
      name: '',
      id: '',
    },
    totals: {
      assetValue: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1000.00',
        currency: '$1,000.00',
      },
    },
    property: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'Motor Vehicle',
          details2: '16 Wicklow Avenue, Croydon South, VIC, Australia, 5000',
          details3: 'Lender A',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
            {
              id: '2',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    vehicles: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    cashInBank: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
            {
              lender: 'Lender B',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: true,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherInvestments: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    cardsAndCredit: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherLoans: {
      assetValue: {
        value: '0.00',
        currency: '$0.00',
      },
      borrowed: {
        value: '0.00',
        currency: '$0.00',
      },
      owing: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyExpense: {
        value: '0.00',
        currency: '$0.00',
      },
      rows: [],
    },
    otherLiabilities: {
      assetValue: {
        value: '0.00',
        currency: '$0.00',
      },
      borrowed: {
        value: '0.00',
        currency: '$0.00',
      },
      owing: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyExpense: {
        value: '0.00',
        currency: '$0.00',
      },
      rows: [],
    },
    homeContents: {
      assetValue: {
        value: '0.00',
        currency: '$0.00',
      },
      borrowed: {
        value: '0.00',
        currency: '$0.00',
      },
      owing: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyExpense: {
        value: '0.00',
        currency: '$0.00',
      },
      rows: [],
    },
  },
  secondary: {
    name: '',
    id: '198952036324950016',
    kind: {
      name: '',
      id: '',
    },
    totals: {
      assetValue: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1000.00',
        currency: '$1,000.00',
      },
    },
    property: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'Motor Vehicle',
          details2: '16 Wicklow Avenue, Croydon South, VIC, Australia, 5000',
          details3: 'Lender A',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
            {
              id: '2',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    vehicles: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    cashInBank: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [
            {
              lender: 'Lender A',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: false,
            },
            {
              lender: 'Lender B',
              borrowed: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              owing: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              monthlyExpense: {
                value: '1,000.00',
                currency: '$1,000.00',
              },
              toBePaidOut: true,
            },
          ],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherInvestments: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    cardsAndCredit: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherLoans: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    otherLiabilities: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
    homeContents: {
      assetValue: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      borrowed: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      owing: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      monthlyExpense: {
        value: '1,000.00',
        currency: '$1,000.00',
      },
      rows: [
        {
          details1: 'details 1',
          details2: 'details 2',
          details3: 'details 3',
          owners: [
            {
              id: '1',
              name: 'Bob Jones',
            },
          ],
          splits: [],
          assetValue: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          borrowed: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          owing: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          monthlyExpense: {
            value: '1,000.00',
            currency: '$1,000.00',
          },
          toBePaidOut: true,
        },
      ],
    },
  },
};

export const useAssetsAndLiabilities = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexData>({
    queryKey: ['useAssetsAndLiabilities', application],
    queryFn: () => {
      client.get(`applications/${application}/forms/assets-liabilities`);
      return mockAssetsAndLiabilitiesIndexData;
    },
    enabled: !!application,
    ...options,
  });
};
