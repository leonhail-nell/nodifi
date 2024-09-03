import { YTDPayCalculator } from '@/features';
import { BaseProvider } from '@/providers';
import { format, getYear, setDay, setMonth, setYear } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { YTDPayCalculatorOutput } from './YTDPayCalculator.fixtures';

describe('YTDPayCalculator', () => {
  const WrappedComponent = () => (
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
      <MemoryRouter>
        <YTDPayCalculator />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.post('http://localhost/calculators/ytd-wage', () => {
        return HttpResponse.json(YTDPayCalculatorOutput);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(<WrappedComponent />);
  });

  const currentYear = getYear(new Date()) - 1;
  const payPeriodEnding = format(setYear(setMonth(setDay(new Date(), 30), 6), currentYear), 'dd/MM/yyyy');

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
    cy.get('#financialYearStart').click();
    cy.contains(currentYear).click();
    cy.get('#paidToDate').type(`03122021`);
    cy.get('#payFrequency').click();
    cy.contains('Monthly').click();
    cy.contains('Calculate').click();
    cy.contains('Pay Period Ending must be from').should('exist');
    cy.get('#paidToDate').clear();
    cy.get('#paidToDate').type(payPeriodEnding);
    cy.contains('No').click();
    cy.contains('Calculate').click();
    cy.contains('Start Date Required').should('exist');
    cy.contains('Calculate').click();
    cy.contains('Income must be Greater than 0').should('exist');
  });

  it('calculates year to date pay prior to financial year start', () => {
    cy.get('#financialYearStart').click();
    cy.contains(currentYear).click();
    cy.get('#payFrequency').click();
    cy.contains('Monthly').click();
    cy.get('#paidToDate').type(payPeriodEnding);
    cy.get('#income').type('23456');
    cy.contains('Calculate').click();
    cy.contains('Annualised Results').should('exist');
    cy.contains('Gross').should('exist');
    cy.contains('Amount Per Cycle').should('exist');
    cy.contains('Annualised Amount').should('exist');
    cy.contains('Monthly').should('exist');
  });

  it('calculates year to date pay prior to mid year start', () => {
    cy.get('#financialYearStart').click();
    cy.contains(currentYear).click();
    cy.contains('No').click();
    cy.get('#midYearStartDate').type(payPeriodEnding);
    cy.get('#payFrequency').click();
    cy.contains('Monthly').click();
    cy.get('#paidToDate').type(payPeriodEnding);
    cy.get('#income').type('23456');
    cy.contains('Calculate').click();
    cy.contains('Annualised Results').should('exist');
    cy.contains('Gross').should('exist');
    cy.contains('Amount Per Cycle').should('exist');
    cy.contains('Annualised Amount').should('exist');
    cy.contains('Monthly').should('exist');
  });
});
