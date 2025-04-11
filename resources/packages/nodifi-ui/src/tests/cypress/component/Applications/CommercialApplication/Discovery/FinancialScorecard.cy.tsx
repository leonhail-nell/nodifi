import { application, financialScorecardCalculator, roleTree } from '@cy/fixtures';
import {
  CalculatorsFinancialScorecardsEnumsDataType,
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Financial scorecard', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
    ]);

    const roleTreeId = roleTree.get.structures.at(0)?.id;

    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/discovery/role-tree/${roleTreeId}/${roleTreeId}/financial-data`
    );
  });

  it('renders financial scorecard with correct periods', () => {
    cy.letItCook();

    cy.contains('Financial Scorecard').should('exist');
    cy.autocomplete('input.periodType', ['Financial Year']);
    cy.autocomplete('input.numberOfPeriods', ['4']);
    cy.autocomplete('input.toYear', ['2025']);

    cy.getByData(`period-header-cell-0`).contains('2025').should('exist');
    cy.getByData(`period-header-cell-1`).contains('2024').should('exist');
    cy.getByData(`period-header-cell-2`).contains('2023').should('exist');
    cy.getByData(`period-header-cell-3`).contains('2022').should('exist');
  });

  it('should handle adding income expense adjustment', () => {
    cy.clickButton('Adjustments');
    cy.contains('Income and Expense Adjustments').should('exist');

    cy.getByName('incomeAdjustments.0.periods.0.amount').clear().type('500');
    cy.getByName('incomeAdjustments.0.periods.1.amount').clear().type('1000');
    cy.getByName('incomeAdjustments.0.periods.2.amount').clear().type('1500');
    cy.getByName('incomeAdjustments.0.periods.3.amount').clear().type('2500');

    cy.worker([
      http.post(`http://localhost/calculators/financial-scorecard`, () => {
        return HttpResponse.json({
          ...financialScorecardCalculator.post,
          periods: [
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '500.00',
                currency: '$500.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-500.00',
                currency: '-$500.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '500.00',
                currency: '$500.00',
              },
              year: '2025',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              incomeExpenseAdjustments: [
                {
                  id: 'Nxo22THq',
                  amount: {
                    value: '500.00',
                    currency: '$500.00',
                  },
                  description: 'text',
                },
              ],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '1000.00',
                currency: '$1,000.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-1000.00',
                currency: '-$1,000.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '1000.00',
                currency: '$1,000.00',
              },
              year: '2024',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              incomeExpenseAdjustments: [
                {
                  id: 'Nxo22THq',
                  amount: {
                    value: '1000.00',
                    currency: '$1,000.00',
                  },
                  description: 'text',
                },
              ],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '1500.00',
                currency: '$1,500.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-1500.00',
                currency: '-$1,500.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '1500.00',
                currency: '$1,500.00',
              },
              year: '2023',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              incomeExpenseAdjustments: [
                {
                  id: 'Nxo22THq',
                  amount: {
                    value: '1500.00',
                    currency: '$1,500.00',
                  },
                  description: 'text',
                },
              ],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-2000.00',
                currency: '-$2,000.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '2000.00',
                currency: '$2,000.00',
              },
              year: '2022',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              incomeExpenseAdjustments: [
                {
                  id: 'Nxo22THq',
                  amount: {
                    value: '2000.00',
                    currency: '$2,000.00',
                  },
                  description: 'text',
                },
              ],
            },
          ],
          collectedIncomeExpenseAdjustments: [
            {
              id: 'Nxo22THq',
              periods: [
                {
                  year: '2025',
                  amount: {
                    value: '500.00',
                    currency: '$500.00',
                  },
                },
                {
                  year: '2024',
                  amount: {
                    value: '1000.00',
                    currency: '$1,000.00',
                  },
                },
                {
                  year: '2023',
                  amount: {
                    value: '1500.00',
                    currency: '$1,500.00',
                  },
                },
                {
                  year: '2022',
                  amount: {
                    value: '2000.00',
                    currency: '$2,000.00',
                  },
                },
              ],
              description: 'text',
            },
          ],
        });
      }),
    ]);

    cy.clickButton('Close');

    cy.getByData(`period-total-income-adjustment-cell-0`).contains('$ 500').should('exist');
    cy.getByData(`period-total-income-adjustment-cell-1`).contains('$ 1,000').should('exist');
    cy.getByData(`period-total-income-adjustment-cell-2`).contains('$ 1,500').should('exist');
    cy.getByData(`period-total-income-adjustment-cell-3`).contains('$ 2,000').should('exist');

    cy.getByData(`income-adjustment-row-0-period-adjustment-cell-0`).contains('$ 500').should('exist');
    cy.getByData(`income-adjustment-row-0-period-adjustment-cell-1`).contains('$ 1,000').should('exist');
    cy.getByData(`income-adjustment-row-0-period-adjustment-cell-2`).contains('$ 1,500').should('exist');
    cy.getByData(`income-adjustment-row-0-period-adjustment-cell-3`).contains('$ 2,000').should('exist');
  });

  it('should handle adding amortisation data', () => {
    cy.getByName('input.periods.0.amortisationAmount').clear().type('25');
    cy.getByName('input.periods.1.amortisationAmount').clear().type('50');
    cy.getByName('input.periods.2.amortisationAmount').clear().type('75');
    cy.getByName('input.periods.3.amortisationAmount').clear().type('100');

    cy.worker([
      http.post(`http://localhost/calculators/financial-scorecard`, () => {
        return HttpResponse.json({
          ...financialScorecardCalculator.post,
          periods: [
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '25.00',
                currency: '$25.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-25.00',
                currency: '-$25.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              year: '2025',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '25.00',
                currency: '$25.00',
              },
              incomeExpenseAdjustments: [],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '50.00',
                currency: '$50.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-50.00',
                currency: '-$50.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              year: '2024',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '50.00',
                currency: '$50.00',
              },
              incomeExpenseAdjustments: [],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '75.00',
                currency: '$75.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-75.00',
                currency: '-$75.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              year: '2023',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '75.00',
                currency: '$75.00',
              },
              incomeExpenseAdjustments: [],
            },
            {
              grossMargin: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitAfterTax: {
                value: '0.00',
                currency: '$0.00',
              },
              ebitda: {
                value: '100.00',
                currency: '$100.00',
              },
              numberOfDays: 365,
              operatingExpenses: {
                value: '-100.00',
                currency: '-$100.00',
              },
              cashRatio: {
                workingCapitalDays: 0,
                receivableDays: 0,
                inventoryDays: 0,
                payablesDays: 0,
              },
              totalIncomeExpenseAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              year: '2022',
              dataType: 'Draft',
              numberOfMonths: '12',
              operatingRevenue: {
                value: '0.00',
                currency: '$0.00',
              },
              costOfGoodsSold: {
                value: '0.00',
                currency: '$0.00',
              },
              taxPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              netProfitBeforeTax: {
                value: '0.00',
                currency: '$0.00',
              },
              interestPaid: {
                value: '0.00',
                currency: '$0.00',
              },
              depreciationAmount: {
                value: '0.00',
                currency: '$0.00',
              },
              ownersSalaryAdjustments: {
                value: '0.00',
                currency: '$0.00',
              },
              dividends: {
                value: '0.00',
                currency: '$0.00',
              },
              balanceSheet: {
                netPosition: {
                  value: '0.00',
                  currency: '$0.00',
                },
                numberOfMonths: '12',
                cash: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsReceivable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                inventory: {
                  value: '0.00',
                  currency: '$0.00',
                },
                fixedAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentAssets: {
                  value: '0.00',
                  currency: '$0.00',
                },
                accountsPayable: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
                totalCurrentLiabilities: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              lending: {
                totalExistingLending: {
                  value: '0.00',
                  currency: '$0.00',
                },
                currentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
                nonCurrentLoans: {
                  value: '0.00',
                  currency: '$0.00',
                },
              },
              annualisationCommentary: null,
              amortisationAmount: {
                value: '100.00',
                currency: '$100.00',
              },
              incomeExpenseAdjustments: [],
            },
          ],
        });
      }),
    ]);

    cy.getByData(`period-ebitda-cell-0`).contains('$ 25').should('exist');
    cy.getByData(`period-ebitda-cell-1`).contains('$ 50').should('exist');
    cy.getByData(`period-ebitda-cell-2`).contains('$ 75').should('exist');
    cy.getByData(`period-ebitda-cell-3`).contains('$ 100').should('exist');
  });

  it('avoid resetting number of months when data type is change to interim', () => {
    cy.getByName('input.periods.0.numberOfMonths').clear().type('3');
    cy.getByName('input.periods.1.numberOfMonths').clear().type('2');
    cy.getByName('input.periods.2.numberOfMonths').clear().type('1');
    cy.getByName('input.periods.3.numberOfMonths').clear().type('4');
    cy.autocomplete('input.periods.0.dataType', [CalculatorsFinancialScorecardsEnumsDataType.Interim]);
    cy.autocomplete('input.periods.1.dataType', [CalculatorsFinancialScorecardsEnumsDataType.Interim]);
    cy.autocomplete('input.periods.2.dataType', [CalculatorsFinancialScorecardsEnumsDataType.Interim]);
    cy.autocomplete('input.periods.3.dataType', [CalculatorsFinancialScorecardsEnumsDataType.Interim]);
    cy.contains('button', 'Annualise').should('exist');
    cy.getByName('input.periods.0.numberOfMonths').should('have.value', '3');
    cy.getByName('input.periods.1.numberOfMonths').should('have.value', '2');
    cy.getByName('input.periods.2.numberOfMonths').should('have.value', '1');
    cy.getByName('input.periods.3.numberOfMonths').should('have.value', '4');
  });
});
