import { BASCalculator } from '@/features';
import { BaseProvider } from '@/providers';
import { HttpResponse, http } from 'msw';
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
    cy.mount(<WrappedComponent />);
  });

  it('it can can calculate GST on Sales and Sales Net of GST', () => {
    cy.contains('BAS Calculator').should('exist');
    cy.contains('Total Sales Ex GST').should('exist');

    cy.get('[name="name"]').type('Jane');
    cy.get('[name="description"]').type('Lorem ipsum doler sit amet.');

    cy.get('[data-testid="bas-form-add-button"]').should('exist');
    cy.get('[name="fiscalQuarters.0.totalSalesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.0.gstOnSales"]').should('exist');
    cy.get('[name="fiscalQuarters.0.gstOnPurchases"]').should('exist');
    cy.get('[name="fiscalQuarters.0.totalPurchasesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.0.adjustments"]').should('exist');
    cy.get('[name="fiscalQuarters.0.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="fiscalQuarters.1.totalSalesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.1.gstOnSales"]').should('exist');
    cy.get('[name="fiscalQuarters.1.gstOnPurchases"]').should('exist');
    cy.get('[name="fiscalQuarters.1.totalPurchasesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.1.adjustments"]').should('exist');
    cy.get('[name="fiscalQuarters.1.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="fiscalQuarters.2.totalSalesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.2.gstOnSales"]').should('exist');
    cy.get('[name="fiscalQuarters.2.gstOnPurchases"]').should('exist');
    cy.get('[name="fiscalQuarters.2.totalPurchasesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.2.adjustments"]').should('exist');
    cy.get('[name="fiscalQuarters.2.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="fiscalQuarters.3.totalSalesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.3.gstOnSales"]').should('exist');
    cy.get('[name="fiscalQuarters.3.gstOnPurchases"]').should('exist');
    cy.get('[name="fiscalQuarters.3.totalPurchasesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.3.adjustments"]').should('exist');
    cy.get('[name="fiscalQuarters.3.salariesAndWages"]').should('exist');

    cy.get('[data-testid="bas-form-remove-button"]').should('exist');
    cy.get('[data-testid="bas-form-remove-button"]').click();
    cy.get('[name="fiscalQuarters.3.totalSalesExGst"]').should('not.exist');
    cy.get('[name="fiscalQuarters.3.gstOnSales"]').should('not.exist');
    cy.get('[name="fiscalQuarters.3.gstOnPurchases"]').should('not.exist');
    cy.get('[name="fiscalQuarters.3.totalPurchasesExGst"]').should('not.exist');
    cy.get('[name="fiscalQuarters.3.adjustments"]').should('not.exist');
    cy.get('[name="fiscalQuarters.3.salariesAndWages"]').should('not.exist');

    cy.get('[data-testid="bas-form-add-button"]').click();
    cy.get('[name="fiscalQuarters.3.totalSalesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.3.gstOnSales"]').should('exist');
    cy.get('[name="fiscalQuarters.3.gstOnPurchases"]').should('exist');
    cy.get('[name="fiscalQuarters.3.totalPurchasesExGst"]').should('exist');
    cy.get('[name="fiscalQuarters.3.adjustments"]').should('exist');
    cy.get('[name="fiscalQuarters.3.salariesAndWages"]').should('exist');

    cy.get('[name="fiscalQuarters.0.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.1.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.2.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.3.totalSalesExGst"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.0.gstOnSales"]').type('10000', { force: true });
    cy.get('[name="fiscalQuarters.1.gstOnSales"]').type('10000', { force: true });
    cy.get('[name="fiscalQuarters.2.gstOnSales"]').type('10000', { force: true });
    cy.get('[name="fiscalQuarters.3.gstOnSales"]').type('10000', { force: true });
    cy.contains('$110,000.00').should('exist');
    cy.contains('$440,000.00').should('exist');

    cy.get('[name="fiscalQuarters.0.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.1.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.2.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.3.totalPurchasesExGst"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.0.gstOnPurchases"]').type('5000', { force: true });
    cy.get('[name="fiscalQuarters.1.gstOnPurchases"]').type('5000', { force: true });
    cy.get('[name="fiscalQuarters.2.gstOnPurchases"]').type('5000', { force: true });
    cy.get('[name="fiscalQuarters.3.gstOnPurchases"]').type('5000', { force: true });
    cy.contains('$55,000.00').should('exist');
    cy.contains('$220,000.00').should('exist');

    cy.get('[name="fiscalQuarters.0.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.1.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.2.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.3.adjustments"]').type('2000', { force: true });

    cy.get('[name="fiscalQuarters.0.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.1.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.2.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.3.salariesAndWages"]').type('12000', { force: true });

    // Total Expenses Ex GST
    cy.contains('$256,000.00').should('exist');

    // BAS Profit
    cy.contains('$144,000.00').should('exist');
  });
});
