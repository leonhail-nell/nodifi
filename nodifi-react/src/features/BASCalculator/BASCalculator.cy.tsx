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
    // Intitial content of the page
    cy.contains('BAS Calculator').should('exist');
    cy.contains('Total Sales Includes GST').should('exist');

    cy.get('[name="name"]').type('Jane');
    cy.get('[name="description"]').type('Lorem ipsum doler sit amet.');

    cy.get('[name="fiscalQuarters.0.totalSales"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.1.totalSales"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.2.totalSales"]').type('100000', { force: true });
    cy.get('[name="fiscalQuarters.3.totalSales"]').type('100000', { force: true });
    cy.get('div[id="fiscalQuarters.0.totalSalesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.1.totalSalesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.2.totalSalesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.3.totalSalesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();

    // GST on Sales Total
    cy.contains('-$36,363.64').should('exist');
    // Sales Net of GST Total
    cy.contains('$363,636.36').should('exist');

    cy.get('[name="fiscalQuarters.0.totalPurchases"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.1.totalPurchases"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.2.totalPurchases"]').type('50000', { force: true });
    cy.get('[name="fiscalQuarters.3.totalPurchases"]').type('50000', { force: true });

    cy.get('div[id="fiscalQuarters.0.totalPurchasesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.1.totalPurchasesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.2.totalPurchasesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    cy.get('div[id="fiscalQuarters.3.totalPurchasesIncludesGst"]').click({ force: true });
    cy.get('li.MuiButtonBase-root').eq(0).click();
    // GST on Purchases Total
    cy.contains('-$18,181.80').should('exist');

    // Purchases Net of GST Total
    cy.contains('$181,818.20').should('exist');

    cy.get('[name="fiscalQuarters.0.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.1.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.2.adjustments"]').type('2000', { force: true });
    cy.get('[name="fiscalQuarters.3.adjustments"]').type('2000', { force: true });

    cy.get('[name="fiscalQuarters.0.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.1.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.2.salariesAndWages"]').type('12000', { force: true });
    cy.get('[name="fiscalQuarters.3.salariesAndWages"]').type('12000', { force: true });

    // Total Expenses Net of GST
    cy.contains('$237,818.20').should('exist');

    // BAS Profit Total
    cy.contains('$125,818.16').should('exist');

    cy.wait(5);
  });
});
