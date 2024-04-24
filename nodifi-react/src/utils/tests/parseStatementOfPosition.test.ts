import { StatementOfPositionFormSchemaType } from '@/components';
import { describe, expect, it } from 'vitest';
import { transformStatementOfPosition } from '../StatementOfPosition';

describe('transformStatementOfPosition function', () => {
  it('should return null when data is undefined', () => {
    expect(transformStatementOfPosition()).toBeNull();
  });

  it('should return parsed data', () => {
    const data: { input: StatementOfPositionFormSchemaType } = {
      input: {
        parties: [
          {
            id: '1',
            name: 'John Doe',
            kind: {
              id: '4-1',
              name: 'Individual',
            },
          },
        ],
        name: 'John Doe',
        description: 'Description',
        assets: {
          cashInBank: [
            {
              category: 'Cash in Bank',
              description: 'Bank 1',
              amount: '1000',
            },
          ],
          property: [
            {
              category: 'Property',
              description: 'Property 1',
              amount: '2000',
            },
          ],
          investmentsAndSuperannuation: [
            {
              category: 'Investments and Superannuation',
              description: 'Investment 1',
              amount: '3000',
            },
          ],
          vehiclesAndEquipment: [
            {
              category: 'Vehicles and Equipment',
              description: 'Investment 1',
              amount: '3000',
            },
          ],
          businessInvestments: [
            {
              category: 'Business Investments',
              description: 'Business Investment 1',
              amount: '4000',
            },
          ],
          otherAssets: [
            {
              category: 'Other Assets',
              description: 'Other Asset 1',
              amount: '5000',
            },
          ],
        },
        liabilities: {
          creditCardsAndOverdrafts: [
            {
              category: 'Credit Cards & Overdrafts',
              description: 'Credit Card 1',
              amount: '1000',
            },
          ],
          mortgages: [
            {
              category: 'Mortgages',
              description: 'Mortgage 1',
              amount: '2000',
            },
          ],
          investmentAndMarginLoans: [
            {
              category: 'Investment & Margin Loans',
              description: 'Investment and Margin Loan 1',
              amount: '3000',
            },
          ],
          vehicleAndEquipmentLoans: [
            {
              category: 'Vehicle & Equipment Loans',
              description: 'Vehicle and Equipment Loan 1',
              amount: '4000',
            },
          ],
          businessLoans: [
            {
              category: 'Business Loans',
              description: 'Business Loan 1',
              amount: '5000',
            },
          ],
          otherLoans: [
            {
              category: 'Other Loans',
              description: 'Other Loan 1',
              amount: '6000',
            },
          ],
        },
      },
    };

    expect(transformStatementOfPosition(data)).toEqual({
      parties: [
        {
          id: '1',
          name: 'John Doe',
          kind: {
            id: '4-1',
            name: 'Individual',
          },
        },
      ],
      name: 'John Doe',
      description: 'Description',
      assets: [
        {
          category: 'Cash in Bank',
          description: 'Bank 1',
          amount: '1000',
        },
        {
          category: 'Property',
          description: 'Property 1',
          amount: '2000',
        },
        {
          category: 'Investments and Superannuation',
          description: 'Investment 1',
          amount: '3000',
        },
        {
          category: 'Vehicles and Equipment',
          description: 'Investment 1',
          amount: '3000',
        },
        {
          category: 'Business Investments',
          description: 'Business Investment 1',
          amount: '4000',
        },
        {
          category: 'Other Assets',
          description: 'Other Asset 1',
          amount: '5000',
        },
      ],
      liabilities: [
        {
          category: 'Credit Cards & Overdrafts',
          description: 'Credit Card 1',
          amount: '1000',
        },
        {
          category: 'Mortgages',
          description: 'Mortgage 1',
          amount: '2000',
        },
        {
          category: 'Investment & Margin Loans',
          description: 'Investment and Margin Loan 1',
          amount: '3000',
        },
        {
          category: 'Vehicle & Equipment Loans',
          description: 'Vehicle and Equipment Loan 1',
          amount: '4000',
        },
        {
          category: 'Business Loans',
          description: 'Business Loan 1',
          amount: '5000',
        },
        {
          category: 'Other Loans',
          description: 'Other Loan 1',
          amount: '6000',
        },
      ],
    });
  });
});
