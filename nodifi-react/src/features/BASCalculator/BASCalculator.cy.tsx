import { BASCalculator } from '@/features';
import { BaseProvider } from '@/providers';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { BASCalculatorOutput } from './BASCalculator.fixtures';

describe('BASCalculator', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <BASCalculator />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.post('http://localhost/calculators/business-activity-statement', () => {
        return HttpResponse.json(BASCalculatorOutput);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(
      <MemoryRouter initialEntries={[`/calculators/business-activity-statement`]}>
        <WrappedComponent />
      </MemoryRouter>
    );
  });

  it('it can can calculate GST on Sales and Sales Net of GST', () => {
    cy.contains('BAS Profit Calculator').should('exist');
    cy.contains('Total Sales (ex GST)').should('exist');

    cy.get('[name="input.name"]').type('Jane');
    cy.get('[name="input.description"]').type('Lorem ipsum doler sit amet.');

    cy.get('[data-testid="bas-form-add-button"]').should('exist');
    cy.get('[name="input.fiscalQuarters.0.totalSalesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.0.totalPurchasesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.0.adjustments"]').should('exist');
    cy.get('[name="input.fiscalQuarters.0.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="input.fiscalQuarters.1.totalSalesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.1.totalPurchasesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.1.adjustments"]').should('exist');
    cy.get('[name="input.fiscalQuarters.1.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="input.fiscalQuarters.2.totalSalesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.2.totalPurchasesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.2.adjustments"]').should('exist');
    cy.get('[name="input.fiscalQuarters.2.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="input.fiscalQuarters.3.totalSalesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.totalPurchasesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.adjustments"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-remove-button"]').should('exist');
    cy.get('[data-testid="bas-form-remove-button"]').click();
    cy.get('[name="input.fiscalQuarters.3.totalSalesExGst"]').should('not.exist');
    cy.get('[name="input.fiscalQuarters.3.totalPurchasesExGst"]').should('not.exist');
    cy.get('[name="input.fiscalQuarters.3.adjustments"]').should('not.exist');
    cy.get('[name="input.fiscalQuarters.3.salariesAndWages"]').should('not.exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="input.fiscalQuarters.3.totalSalesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.totalPurchasesExGst"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.adjustments"]').should('exist');
    cy.get('[name="input.fiscalQuarters.3.salariesAndWages"]').should('exist');

    cy.get('[name="input.fiscalQuarters.0.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="input.fiscalQuarters.1.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="input.fiscalQuarters.2.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="input.fiscalQuarters.3.totalSalesExGst"]').type('100000', { force: true });
    cy.contains('$400,000.00').should('exist');

    cy.get('[name="input.fiscalQuarters.0.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="input.fiscalQuarters.1.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="input.fiscalQuarters.2.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="input.fiscalQuarters.3.totalPurchasesExGst"]').type('50000', { force: true });
    cy.contains('$200,000.00').should('exist');

    cy.get('[name="input.fiscalQuarters.0.adjustments"]').type('2000', { force: true });
    cy.get('[name="input.fiscalQuarters.1.adjustments"]').type('2000', { force: true });
    cy.get('[name="input.fiscalQuarters.2.adjustments"]').type('2000', { force: true });
    cy.get('[name="input.fiscalQuarters.3.adjustments"]').type('2000', { force: true });

    cy.get('[name="input.fiscalQuarters.0.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="input.fiscalQuarters.1.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="input.fiscalQuarters.2.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="input.fiscalQuarters.3.salariesAndWages"]').type('12000', { force: true });

    // Total Expenses Ex GST
    cy.contains('$256,000.00').should('exist');

    // BAS Profit
    cy.contains('$144,000.00').should('exist');
  });
});
