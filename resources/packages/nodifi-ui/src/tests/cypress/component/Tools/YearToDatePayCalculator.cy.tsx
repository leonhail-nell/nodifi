import { nodifiToolsRoutes } from '@/routes';
import { format, getYear, setDay, setMonth, setYear } from 'date-fns';

describe('YTDPayCalculator', () => {
  const currentYear = getYear(new Date()) - 1;
  const payPeriodEnding = format(setYear(setMonth(setDay(new Date(), 30), 6), currentYear), 'dd/MM/yyyy');

  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: nodifiToolsRoutes,
      initialRoute: '/ytd-calculator',
    });
  });

  it('display ytd calculator page', () => {
    cy.contains('Year to Date Pay Calculator').should('exist');
    cy.contains(
      'This calculator allows you to calculate the gross or net income for an individual based on a single payslip.'
    ).should('exist');
    cy.contains('Financial Year').should('exist');
    cy.contains('Started Prior to Financial Year?').should('exist');
    cy.contains('Yes').should('exist');
    cy.contains('No').should('exist');
    cy.contains('No').click();
    cy.contains('Start Date').should('exist');
    cy.contains('Pay Period Ending').should('exist');
    cy.contains('Pay Frequency').should('exist');
    cy.contains('Year To Date Income').should('exist');
    cy.contains('Calculate').should('exist');
    cy.contains('Annualised Results').should('not.exist');
  });

  it('validates some required fields', () => {
    cy.contains('Calculate').click();
    cy.contains('Pay Period Ending Required').should('exist');

    cy.autocomplete('financialYearStart', [`${currentYear}`]);

    cy.getByName('paidToDate').clear().type(`03122021`);

    cy.autocomplete('payFrequency', ['Monthly', 'Calculate', 'Pay Period Ending must be from']);

    cy.getByName('paidToDate').clear().type(payPeriodEnding);

    cy.radioByName('isStartedPriorToFinancialYear', ['No']);

    cy.clickButton('Calculate').click();
    cy.contains('Start Date Required').should('exist');

    cy.clickButton('Calculate').click();
    cy.contains('Income must be Greater than 0').should('exist');
  });

  it('calculates year to date pay prior to financial year start', () => {
    cy.autocomplete('financialYearStart', [`${currentYear}`]);

    cy.autocomplete('payFrequency', ['Monthly']);

    cy.getByName('paidToDate').clear().type(payPeriodEnding);

    cy.getByName('income').type('23456');

    cy.clickButton('Calculate').click();

    cy.contains('Annualised Results').should('exist');
    cy.contains('Gross').should('exist');
    cy.contains('Amount Per Cycle').should('exist');
    cy.contains('Annualised Amount').should('exist');
    cy.contains('Monthly').should('exist');
  });

  it('calculates year to date pay prior to mid year start', () => {
    cy.autocomplete('financialYearStart', [`${currentYear}`]);

    cy.radioByName('isStartedPriorToFinancialYear', ['No']);

    cy.getByName('midYearStartDate').type(payPeriodEnding);

    cy.autocomplete('payFrequency', ['Monthly']);

    cy.getByName('paidToDate').clear().type(payPeriodEnding);

    cy.getByName('income').type('23456');

    cy.clickButton('Calculate').click();

    cy.contains('Annualised Results').should('exist');
    cy.contains('Gross').should('exist');
    cy.contains('Amount Per Cycle').should('exist');
    cy.contains('Annualised Amount').should('exist');
    cy.contains('Monthly').should('exist');
  });
});
